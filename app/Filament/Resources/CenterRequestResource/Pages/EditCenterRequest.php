<?php

namespace App\Filament\Resources\CenterRequestResource\Pages;

use App\Filament\Resources\CenterRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCenterRequest extends EditRecord
{
    protected static string $resource = CenterRequestResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Eager load all relationships
        $this->record->load([
            'center.company.province',
            'center.company.ward',
            'center.province',
            'center.ward',
            'center.centerType',
            'center.teachingContents',
            'center.targets',
            'center.employees.educationLevel',
            'center.evidences'
        ]);

        // Manually populate the form data with relationship data
        if ($this->record->center) {
            $center = $this->record->center;

            // Company data
            if ($center->company) {
                $data['center']['company'] = [
                    'company_code' => $center->company->company_code,
                    'name' => $center->company->name,
                    'director_full_name' => $center->company->director_full_name,
                    'phone' => $center->company->phone,
                    'email' => $center->company->email,
                    'address' => $center->company->address,
                    'province' => ['name' => $center->company->province?->name],
                    'ward' => ['name' => $center->company->ward?->name],
                ];
            }

            // Center data
            $data['center'] = array_merge($data['center'] ?? [], [
                'center_code' => $center->center_code,
                'name' => $center->name,
                'contact_phone' => $center->contact_phone,
                'director_name' => $center->director_name,
                'establishment_decision_number' => $center->establishment_decision_number,
                'effective_date' => $center->effective_date,
                'expiry_date' => $center->expiry_date,
                'email' => $center->email,
                'address_detail' => $center->address_detail,
                'province' => ['name' => $center->province?->name],
                'ward' => ['name' => $center->ward?->name],
                'centerType' => ['name' => $center->centerType?->name],
                'teaching_contents' => $center->teachingContents->pluck('name')->toArray(),
                'targets' => $center->targets->toArray(),
            ]);

            // Employee data
            if ($center->employees->isNotEmpty()) {
                $employee = $center->employees->first();
                $data['center']['employees'] = [[
                    'employee_code' => $employee->employee_code,
                    'full_name' => $employee->full_name,
                    'birth_date' => $employee->birth_date,
                    'id_number' => $employee->id_number,
                    'is_vietnamese' => $employee->is_vietnamese,
                    'educationLevel' => ['name' => $employee->educationLevel?->name],
                    'education_title' => $employee->education_title,
                    'pedagogical_certificate' => $employee->pedagogical_certificate,
                    'professional_certificate' => $employee->professional_certificate,
                    'other' => $employee->other,
                ]];
            }

            // Evidence data
            if ($center->evidences->isNotEmpty()) {
                $data['center']['evidences'] = $center->evidences->map(function ($evidence) {
                    return [
                        'category' => $evidence->category,
                        'original_filename' => $evidence->original_filename,
                        'stored_path' => $evidence->stored_path,
                    ];
                })->toArray();
            }
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Duyệt')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['approval_status' => 'approved']);
                    $this->notify('success', 'Đã duyệt tài khoản');
                })
                ->color('success'),
            Actions\Action::make('reject')
                ->label('Từ chối')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update(['approval_status' => 'rejected']);
                    $this->notify('danger', 'Đã từ chối tài khoản');
                })
                ->color('danger'),
        ];
    }
}
