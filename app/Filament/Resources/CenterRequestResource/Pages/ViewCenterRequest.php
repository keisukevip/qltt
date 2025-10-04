<?php

namespace App\Filament\Resources\CenterRequestResource\Pages;

use App\Filament\Resources\CenterRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewCenterRequest extends ViewRecord
{
    protected static string $resource = CenterRequestResource::class;

    protected function mutateInfolistDataBeforeFill(array $data): array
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

        return $data;
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Thông tin tài khoản')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('Tên trung tâm'),
                        Infolists\Components\TextEntry::make('email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('approval_status')
                            ->label('Trạng thái duyệt')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                            }),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Ngày tạo')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Thông tin công ty')
                    ->schema([
                        Infolists\Components\TextEntry::make('center.company.company_code')
                            ->label('Mã số công ty'),
                        Infolists\Components\TextEntry::make('center.company.name')
                            ->label('Tên công ty'),
                        Infolists\Components\TextEntry::make('center.company.director_full_name')
                            ->label('Họ tên giám đốc công ty'),
                        Infolists\Components\TextEntry::make('center.company.phone')
                            ->label('Số điện thoại'),
                        Infolists\Components\TextEntry::make('center.company.email')
                            ->label('Email công ty'),
                        Infolists\Components\TextEntry::make('center.company.address')
                            ->label('Địa chỉ công ty'),
                        Infolists\Components\TextEntry::make('center.company.province.name')
                            ->label('Tỉnh/Thành phố'),
                        Infolists\Components\TextEntry::make('center.company.ward.name')
                            ->label('Phường/Xã'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Thông tin trung tâm')
                    ->schema([
                        Infolists\Components\TextEntry::make('center.center_code')
                            ->label('Mã trung tâm'),
                        Infolists\Components\TextEntry::make('center.name')
                            ->label('Tên trung tâm'),
                        Infolists\Components\TextEntry::make('center.contact_phone')
                            ->label('Số điện thoại liên hệ'),
                        Infolists\Components\TextEntry::make('center.director_name')
                            ->label('Tên giám đốc trung tâm'),
                        Infolists\Components\TextEntry::make('center.establishment_decision_number')
                            ->label('Số quyết định thành lập'),
                        Infolists\Components\TextEntry::make('center.effective_date')
                            ->label('Ngày hiệu lực')
                            ->date('d/m/Y'),
                        Infolists\Components\TextEntry::make('center.expiry_date')
                            ->label('Ngày hết hạn')
                            ->date('d/m/Y'),
                        Infolists\Components\TextEntry::make('center.email')
                            ->label('Email trung tâm'),
                        Infolists\Components\TextEntry::make('center.address_detail')
                            ->label('Địa chỉ trung tâm'),
                        Infolists\Components\TextEntry::make('center.province.name')
                            ->label('Tỉnh/Thành phố'),
                        Infolists\Components\TextEntry::make('center.ward.name')
                            ->label('Phường/Xã'),
                        Infolists\Components\TextEntry::make('center.centerType.name')
                            ->label('Loại hình trung tâm'),
                        Infolists\Components\TextEntry::make('center.teachingContents')
                            ->label('Nội dung giảng dạy')
                            ->formatStateUsing(function ($state) {
                                if ($state instanceof \Illuminate\Support\Collection) {
                                    $names = $state->pluck('name')->toArray();
                                    return empty($names) ? '—' : implode(', ', $names);
                                }
                                return '—';
                            }),
                        Infolists\Components\TextEntry::make('center.targets')
                            ->label('Đối tượng')
                            ->formatStateUsing(function ($state) {
                                if ($state instanceof \Illuminate\Support\Collection) {
                                    $names = $state->pluck('name')->toArray();
                                    return empty($names) ? '—' : implode(', ', $names);
                                }
                                return '—';
                            }),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Thông tin giám đốc (nhân viên)')
                    ->schema([
                        Infolists\Components\TextEntry::make('center.employees.0.employee_code')
                            ->label('Mã nhân viên'),
                        Infolists\Components\TextEntry::make('center.employees.0.full_name')
                            ->label('Họ và tên'),
                        Infolists\Components\TextEntry::make('center.employees.0.birth_date')
                            ->label('Ngày sinh')
                            ->date('d/m/Y'),
                        Infolists\Components\TextEntry::make('center.employees.0.id_number')
                            ->label('CCCD/Hộ chiếu'),
                        Infolists\Components\IconEntry::make('center.employees.0.is_vietnamese')
                            ->label('Người Việt Nam')
                            ->boolean(),
                        Infolists\Components\TextEntry::make('center.employees.0.educationLevel.name')
                            ->label('Trình độ'),
                        Infolists\Components\TextEntry::make('center.employees.0.education_title')
                            ->label('Tên trình độ'),
                        Infolists\Components\TextEntry::make('center.employees.0.pedagogical_certificate')
                            ->label('Chứng chỉ nghiệp vụ sư phạm'),
                        Infolists\Components\TextEntry::make('center.employees.0.professional_certificate')
                            ->label('Chứng chỉ chuyên môn'),
                        Infolists\Components\TextEntry::make('center.employees.0.other')
                            ->label('Khác'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('File minh chứng')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('center.evidences')
                            ->label('Danh sách file')
                            ->schema([
                                Infolists\Components\TextEntry::make('category')
                                    ->label('Loại minh chứng'),
                                Infolists\Components\TextEntry::make('original_filename')
                                    ->label('Tên file gốc'),
                                Infolists\Components\TextEntry::make('stored_path')
                                    ->label('Đường dẫn lưu trữ'),
                                Infolists\Components\Actions::make([
                                    Infolists\Components\Actions\Action::make('download')
                                        ->label('Tải xuống')
                                        ->url(function ($record) {
                                            $path = $record['stored_path'] ?? '';
                                            if (empty($path)) return '#';
                                            return route('download.file', $path);
                                        })
                                        ->openUrlInNewTab()
                                        ->icon('heroicon-o-arrow-down-tray'),
                                ]),
                            ])
                            ->columns(3),
                    ]),
            ]);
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
