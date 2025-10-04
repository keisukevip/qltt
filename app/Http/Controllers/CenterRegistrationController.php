<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Center;
use App\Models\CenterType;
use App\Models\District;
use App\Models\Province;
use App\Models\Ward;
use App\Models\Position;
use App\Models\Employee;
use App\Models\TeachingContent;
use App\Models\Target;
use App\Models\User;
use App\Models\Evidence;
use App\Models\EducationLevel;
use App\Notifications\NewCenterRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CenterRegistrationController extends Controller
{
    public function show()
    {
        return view('auth.center-register', [
            'provinces' => Province::orderBy('name')->get(),
            'centerTypes' => CenterType::orderBy('name')->get(),
            'teachingContents' => TeachingContent::orderBy('name')->get(),
            'targets' => Target::orderBy('name')->get(),
            'positions' => Position::orderBy('name')->get(),
            'educationLevels' => EducationLevel::orderBy('name')->get(),
        ]);
    }

    public function wards(Request $request)
    {
        $provinceId = $request->integer('province_id');
        return Ward::where('province_id', $provinceId)->orderBy('name')->get(['id', 'name']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // company
            'company.tax_code' => ['required', 'string', 'max:50'],
            'company.name' => ['required', 'string', 'max:255'],
            'company.province_id' => ['required', 'exists:provinces,id'],
            'company.ward_id' => ['required', 'exists:wards,id'],
            'company.address' => ['required', 'string', 'max:500'],
            'company.director_name' => ['required', 'string', 'max:255'],
            'company.phone' => ['required', 'string', 'max:50'],
            'company.email' => ['required', 'email', 'max:255'],

            // center
            'center.center_code' => ['required', 'string', 'max:50', 'unique:centers,center_code'],
            'center.center_type_id' => ['required', 'exists:center_types,id'],
            'center.name' => ['required', 'string', 'max:255'],
            'center.address_detail' => ['required', 'string', 'max:500'],
            'center.province_id' => ['required', 'exists:provinces,id'],
            'center.ward_id' => ['required', 'exists:wards,id'],
            'center.contact_phone' => ['required', 'string', 'max:50'],
            'center.director_name' => ['required', 'string', 'max:255'],
            'center.establishment_decision_number' => ['required', 'string', 'max:255'],
            'center.effective_date' => ['required', 'date'],
            'center.expiry_date' => ['required', 'date', 'after_or_equal:center.effective_date'],
            'center.email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'center.password' => ['required', 'string', 'min:8', 'max:100'],
            'center.teaching_contents' => ['required', 'array', 'min:1'],
            'center.teaching_contents.*' => ['exists:teaching_contents,id'],
            'center.targets' => ['required', 'array', 'min:1'],
            'center.targets.*' => ['exists:targets,id'],

            // director employee
            'director.position_id' => ['required', 'exists:positions,id'],
            'director.full_name' => ['required', 'string', 'max:255'],
            'director.birth_date' => ['required', 'date'],
            'director.id_number' => ['required', 'string', 'max:100'],
            'director.is_vietnamese' => ['required', 'boolean'],
            'director.education_level_id' => ['required', 'exists:education_levels,id'],
            'director.education_title' => ['required', 'string', 'max:255'],
            'director.pedagogical_certificate' => ['required', 'string', 'max:255'],
            'director.professional_certificate' => ['required', 'string', 'max:255'],
            'director.other' => ['nullable', 'string', 'max:255'],

            // evidence files (PDF)
            'evidence.company_name' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'evidence.center_address' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'evidence.decision_number' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'evidence.director_id' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'evidence.education_level' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'evidence.pedagogical_certificate' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'evidence.professional_certificate' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        return DB::transaction(function () use ($data, $request) {
            $company = Company::create([
                'company_code' => $data['company']['tax_code'],
                'name' => $data['company']['name'],
                'province_id' => $data['company']['province_id'],
                'ward_id' => $data['company']['ward_id'],
                'address' => $data['company']['address'],
                'director_full_name' => $data['company']['director_name'],
                'phone' => $data['company']['phone'],
                'email' => $data['company']['email'],
            ]);

            $center = Center::create([
                'center_code' => $data['center']['center_code'],
                'company_id' => $company->id,
                'center_type_id' => $data['center']['center_type_id'],
                'name' => $data['center']['name'],
                'address_detail' => $data['center']['address_detail'],
                'province_id' => $data['center']['province_id'],
                'ward_id' => $data['center']['ward_id'],
                'contact_phone' => $data['center']['contact_phone'],
                'director_name' => $data['center']['director_name'],
                'establishment_decision_number' => $data['center']['establishment_decision_number'],
                'effective_date' => $data['center']['effective_date'],
                'expiry_date' => $data['center']['expiry_date'] ?? null,
                'email' => $data['center']['email'],
            ]);

            if (!empty($data['center']['teaching_contents'])) {
                $center->teachingContents()->sync($data['center']['teaching_contents']);
            }
            if (!empty($data['center']['targets'])) {
                $center->targets()->sync($data['center']['targets']);
            }

            $director = Employee::create([
                'center_id' => $center->id,
                'position_id' => $data['director']['position_id'],
                'full_name' => $data['director']['full_name'],
                'birth_date' => $data['director']['birth_date'],
                'id_number' => $data['director']['id_number'],
                'is_vietnamese' => $data['director']['is_vietnamese'],
                'education_level_id' => $data['director']['education_level_id'],
                'education_title' => $data['director']['education_title'],
                'pedagogical_certificate' => $data['director']['pedagogical_certificate'],
                'professional_certificate' => $data['director']['professional_certificate'],
                'other' => $data['director']['other'] ?? null,
            ]);

            $user = User::create([
                'name' => $data['center']['name'],
                'email' => $data['center']['email'],
                'password' => Hash::make($data['center']['password']),
                'role' => 'center',
                'center_id' => $center->id,
                'approval_status' => 'pending',
            ]);

            // Save evidence files with readable directory structure
            $evidenceMap = [
                'company_name' => 'company_name',
                'center_address' => 'center_address',
                'decision_number' => 'decision_number',
                'director_id' => 'director_id',
                'education_level' => 'education_level',
                'pedagogical_certificate' => 'pedagogical_certificate',
                'professional_certificate' => 'professional_certificate',
            ];

            foreach ($evidenceMap as $key => $category) {
                if ($request->file("evidence.$key")) {
                    $file = $request->file("evidence.$key");
                    $original = $file->getClientOriginalName();
                    $stored = $file->storeAs(
                        "evidences/centers/{$center->id}/$category",
                        now()->format('Ymd_His') . "_" . str_replace(' ', '_', $original),
                        'public'
                    );
                    Evidence::create([
                        'evidenceable_type' => Center::class,
                        'evidenceable_id' => $center->id,
                        'category' => $category,
                        'original_filename' => $original,
                        'stored_path' => $stored,
                    ]);
                }
            }

            // Send notification to super admins
            $superAdmins = User::where('role', 'superadmin')->get();
            foreach ($superAdmins as $admin) {
                $admin->notify(new NewCenterRegistrationNotification($center->name, $center->center_code));
            }

            return redirect('/')->with('success', 'Đăng ký thành công! Vui lòng chờ Super Admin duyệt tài khoản. Bạn sẽ nhận được email thông báo khi tài khoản được duyệt.');
        });
    }
}
