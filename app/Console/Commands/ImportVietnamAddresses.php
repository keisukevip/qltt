<?php

namespace App\Console\Commands;

use App\Models\District;
use App\Models\Province;
use App\Models\Ward;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ImportVietnamAddresses extends Command
{
    protected $signature = 'addresses:import
        {--url= : A nested JSON endpoint returning provinces -> districts -> wards}
        {--provinces= : Provinces endpoint}
        {--districts= : Districts endpoint (expects province code or id field)}
        {--wards= : Wards endpoint (expects district code or id field)}
        {--province-key=code : Field name for province code}
        {--province-name=name : Field name for province name}
        {--district-key=code : Field name for district code}
        {--district-name=name : Field name for district name}
        {--district-parent-key=province_code : Field name in district for parent province reference}
        {--ward-key=code : Field name for ward code}
        {--ward-name=name : Field name for ward name}
        {--ward-parent-key=district_code : Field name in ward for parent district reference}
        {--nested-province-code=id : Province code key in nested JSON}
        {--nested-province-name=name : Province name key in nested JSON}
        {--nested-districts-key=districts : Key that contains districts under a province}
        {--nested-district-code=code : District code key in nested JSON}
        {--nested-district-name=name : District name key in nested JSON}
        {--nested-wards-key=wards : Key that contains wards under a district or province}
        {--nested-ward-code=code : Ward code key in nested JSON}
        {--nested-ward-name=name : Ward name key in nested JSON}
    ';

    protected $description = 'Import Vietnam provinces, districts, and wards from an external API into the database';

    public function handle(): int
    {
        $nestedUrl = $this->option('url');
        $provincesUrl = $this->option('provinces');
        $districtsUrl = $this->option('districts');
        $wardsUrl = $this->option('wards');

        if ($nestedUrl) {
            return $this->importFromNested($nestedUrl);
        }

        if ($provincesUrl && $districtsUrl && $wardsUrl) {
            return $this->importFromFlat($provincesUrl, $districtsUrl, $wardsUrl);
        }

        $this->error('Please provide either --url (nested) or all of --provinces, --districts, --wards.');
        return self::FAILURE;
    }

    protected function importFromNested(string $url): int
    {
        $this->info("Fetching nested data from: {$url}");
        $response = Http::timeout(60)->acceptJson()->get($url);
        $response->throw();
        $data = $response->json();
        if (is_array($data) && array_key_exists('data', $data) && is_array($data['data'])) {
            $data = $data['data'];
        }

        if (! is_array($data)) {
            $this->error('Invalid JSON structure. Expected an array of provinces.');
            return self::FAILURE;
        }

        // Resolve option mappings
        $pCodeKey = $this->option('nested-province-code') ?: 'id';
        $pNameKey = $this->option('nested-province-name') ?: 'name';
        $dListKey = $this->option('nested-districts-key') ?: 'districts';
        $dCodeKey = $this->option('nested-district-code') ?: 'code';
        $dNameKey = $this->option('nested-district-name') ?: 'name';
        $wListKey = $this->option('nested-wards-key') ?: 'wards';
        $wCodeKey = $this->option('nested-ward-code') ?: 'code';
        $wNameKey = $this->option('nested-ward-name') ?: 'name';

        DB::transaction(function () use ($data, $pCodeKey, $pNameKey, $dListKey, $dCodeKey, $dNameKey, $wListKey, $wCodeKey, $wNameKey) {
            foreach ($data as $provinceItem) {
                $provinceCode = (string) ($provinceItem[$pCodeKey] ?? $provinceItem['code'] ?? $provinceItem['id'] ?? '');
                $provinceName = (string) ($provinceItem[$pNameKey] ?? $provinceItem['name'] ?? $provinceItem['full_name'] ?? '');
                if ($provinceCode === '' || $provinceName === '') {
                    continue;
                }
                $province = Province::updateOrCreate(['code' => $provinceCode], ['name' => $provinceName]);

                // New model: province -> wards directly (no districts)
                // Prefer wards under province, otherwise collect wards under any district key.
                $wardsDirect = $provinceItem[$wListKey] ?? $provinceItem['phuong_xa'] ?? null;
                if (is_array($wardsDirect)) {
                    foreach ($wardsDirect as $wardItem) {
                        $wardCode = (string) ($wardItem[$wCodeKey] ?? $wardItem['code'] ?? $wardItem['id'] ?? '');
                        $wardName = (string) ($wardItem[$wNameKey] ?? $wardItem['name'] ?? $wardItem['full_name'] ?? '');
                        if ($wardName === '') {
                            continue;
                        }
                        Ward::updateOrCreate(
                            ['code' => $wardCode !== '' ? $wardCode : ($provinceCode . '-W-' . md5($wardName))],
                            ['name' => $wardName, 'province_id' => $province->id]
                        );
                    }
                } else {
                    // Some APIs may nest wards under districts key; flatten them into province
                    $districts = $provinceItem[$dListKey] ?? $provinceItem['quan_huyen'] ?? null;
                    if (is_array($districts)) {
                        foreach ($districts as $districtItem) {
                            $wards = $districtItem[$wListKey] ?? $districtItem['phuong_xa'] ?? [];
                            foreach ($wards as $wardItem) {
                                $wardCode = (string) ($wardItem[$wCodeKey] ?? $wardItem['code'] ?? $wardItem['id'] ?? '');
                                $wardName = (string) ($wardItem[$wNameKey] ?? $wardItem['name'] ?? $wardItem['full_name'] ?? '');
                                if ($wardName === '') {
                                    continue;
                                }
                                Ward::updateOrCreate(
                                    ['code' => $wardCode !== '' ? $wardCode : ($provinceCode . '-W-' . md5($wardName))],
                                    ['name' => $wardName, 'province_id' => $province->id]
                                );
                            }
                        }
                    }
                }
            }
        });

        $this->info('Import completed (nested).');
        return self::SUCCESS;
    }

    protected function importFromFlat(string $provincesUrl, string $districtsUrl, string $wardsUrl): int
    {
        $pk = $this->option('province-key') ?: 'code';
        $pn = $this->option('province-name') ?: 'name';
        $dk = $this->option('district-key') ?: 'code';
        $dn = $this->option('district-name') ?: 'name';
        $dpk = $this->option('district-parent-key') ?: 'province_code';
        $wk = $this->option('ward-key') ?: 'code';
        $wn = $this->option('ward-name') ?: 'name';
        $wpk = $this->option('ward-parent-key') ?: 'district_code';

        $this->info('Fetching provinces...');
        $provinces = Http::timeout(60)->acceptJson()->get($provincesUrl)->throw()->json();
        $this->info('Fetching districts...');
        $districts = Http::timeout(60)->acceptJson()->get($districtsUrl)->throw()->json();
        $this->info('Fetching wards...');
        $wards = Http::timeout(60)->acceptJson()->get($wardsUrl)->throw()->json();

        if (! is_array($provinces) || ! is_array($districts) || ! is_array($wards)) {
            $this->error('Invalid JSON from one of the endpoints. Expecting arrays.');
            return self::FAILURE;
        }

        // Build quick maps for parent lookups by code
        $provinceCodeToId = [];

        DB::transaction(function () use ($provinces, $districts, $wards, $pk, $pn, $dk, $dn, $dpk, $wk, $wn, $wpk, &$provinceCodeToId) {
            foreach ($provinces as $p) {
                $code = (string) ($p[$pk] ?? '');
                $name = (string) ($p[$pn] ?? '');
                if ($code === '' || $name === '') {
                    continue;
                }
                $province = Province::updateOrCreate(['code' => $code], ['name' => $name]);
                $provinceCodeToId[$code] = $province->id;
            }

            $districtCodeToId = [];
            foreach ($districts as $d) {
                $code = (string) ($d[$dk] ?? '');
                $name = (string) ($d[$dn] ?? '');
                $parentCode = (string) ($d[$dpk] ?? '');
                if ($code === '' || $name === '' || $parentCode === '') {
                    continue;
                }
                $provinceId = $provinceCodeToId[$parentCode] ?? null;
                if (! $provinceId) {
                    continue;
                }
                $district = District::updateOrCreate(
                    ['code' => $code],
                    ['name' => $name, 'province_id' => $provinceId]
                );
                $districtCodeToId[$code] = $district->id;
            }

            foreach ($wards as $w) {
                $code = (string) ($w[$wk] ?? '');
                $name = (string) ($w[$wn] ?? '');
                $parentCode = (string) ($w[$wpk] ?? '');
                if ($code === '' || $name === '' || $parentCode === '') {
                    continue;
                }
                $districtId = $districtCodeToId[$parentCode] ?? null;
                if (! $districtId) {
                    continue;
                }
                Ward::updateOrCreate(
                    ['code' => $code],
                    ['name' => $name, 'district_id' => $districtId]
                );
            }
        });

        $this->info('Import completed (flat).');
        return self::SUCCESS;
    }
}
