<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CenterRequestResource\Pages;
use App\Models\User;
use App\Models\Center;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Evidence;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CenterRequestResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationLabel = 'Yêu cầu tạo tài khoản trung tâm';
    protected static ?string $pluralModelLabel = 'Yêu cầu tài khoản trung tâm';
    protected static ?string $modelLabel = 'Yêu cầu tài khoản trung tâm';
    protected static ?string $navigationGroup = 'Duyệt yêu cầu';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('role', 'center')
            ->where('approval_status', 'pending')
            ->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Thông tin tài khoản')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Tên trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->disabled(),
                        Forms\Components\Select::make('approval_status')
                            ->label('Trạng thái duyệt')
                            ->options([
                                'pending' => 'Chờ duyệt',
                                'approved' => 'Đã duyệt',
                                'rejected' => 'Từ chối',
                            ])
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Thông tin công ty')
                    ->schema([
                        Forms\Components\TextInput::make('center.company.company_code')
                            ->label('Mã số công ty')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.name')
                            ->label('Tên công ty')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.director_full_name')
                            ->label('Họ tên giám đốc công ty')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.phone')
                            ->label('Số điện thoại')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.email')
                            ->label('Email công ty')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.address')
                            ->label('Địa chỉ công ty')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.province.name')
                            ->label('Tỉnh/Thành phố')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.company.ward.name')
                            ->label('Phường/Xã')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Thông tin trung tâm')
                    ->schema([
                        Forms\Components\TextInput::make('center.center_code')
                            ->label('Mã trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.name')
                            ->label('Tên trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.contact_phone')
                            ->label('Số điện thoại liên hệ')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.director_name')
                            ->label('Tên giám đốc trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.establishment_decision_number')
                            ->label('Số quyết định thành lập')
                            ->disabled(),
                        Forms\Components\DatePicker::make('center.effective_date')
                            ->label('Ngày hiệu lực')
                            ->disabled(),
                        Forms\Components\DatePicker::make('center.expiry_date')
                            ->label('Ngày hết hạn')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.email')
                            ->label('Email trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.address_detail')
                            ->label('Địa chỉ trung tâm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.province.name')
                            ->label('Tỉnh/Thành phố')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.ward.name')
                            ->label('Phường/Xã')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.centerType.name')
                            ->label('Loại hình trung tâm')
                            ->disabled(),
                        Forms\Components\Placeholder::make('center_teaching_contents_display')
                            ->label('Nội dung giảng dạy')
                            ->content(function ($get, $record = null) {
                                $names = $get('center.teaching_contents') ?? [];
                                return empty($names) ? '—' : implode(', ', $names);
                            }),
                        Forms\Components\Placeholder::make('center_targets_display')
                            ->label('Đối tượng')
                            ->content(function ($get, $record = null) {
                                if ($record && $record->relationLoaded('center') && $record->center) {
                                    $names = $record->center->targets->pluck('name')->toArray();
                                    return empty($names) ? '—' : implode(', ', $names);
                                }
                                return '—';
                            }),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Thông tin giám đốc (nhân viên)')
                    ->schema([
                        Forms\Components\TextInput::make('center.employees.0.employee_code')
                            ->label('Mã nhân viên')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.full_name')
                            ->label('Họ và tên')
                            ->disabled(),
                        Forms\Components\DatePicker::make('center.employees.0.birth_date')
                            ->label('Ngày sinh')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.id_number')
                            ->label('CCCD/Hộ chiếu')
                            ->disabled(),
                        Forms\Components\Toggle::make('center.employees.0.is_vietnamese')
                            ->label('Người Việt Nam')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.educationLevel.name')
                            ->label('Trình độ')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.education_title')
                            ->label('Tên trình độ')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.pedagogical_certificate')
                            ->label('Chứng chỉ nghiệp vụ sư phạm')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.professional_certificate')
                            ->label('Chứng chỉ chuyên môn')
                            ->disabled(),
                        Forms\Components\TextInput::make('center.employees.0.other')
                            ->label('Khác')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('File minh chứng')
                    ->schema([
                        Forms\Components\Placeholder::make('evidence_table')
                            ->content(function ($get, $record = null) {
                                $list = $get('center.evidences');
                                $evidences = collect();
                                if (is_array($list)) {
                                    $evidences = collect($list);
                                } elseif ($record && method_exists($record, 'relationLoaded') && $record->relationLoaded('center')) {
                                    $evidences = optional($record->center)->evidences ?? collect();
                                }
                                if ($evidences->isEmpty()) {
                                    return new \Illuminate\Support\HtmlString('—');
                                }
                                $rows = '';
                                foreach ($evidences as $evidence) {
                                    $category = is_array($evidence) ? ($evidence['category'] ?? '') : ($evidence->category ?? '');
                                    $original = is_array($evidence) ? ($evidence['original_filename'] ?? '') : ($evidence->original_filename ?? '');
                                    $path = is_array($evidence) ? ($evidence['stored_path'] ?? '') : ($evidence->stored_path ?? '');
                                    if (!$path) continue;
                                    $safeName = e($original);
                                    $safeCat = e($category);
                                    $url = route('download.file', $path);
                                    $rows .= "<tr>"
                                        . "<td class='px-3 py-2 border'>{$safeCat}</td>"
                                        . "<td class='px-3 py-2 border'>{$safeName}</td>"
                                        . "<td class='px-3 py-2 border text-center'><a href='{$url}' target='_blank' class='text-blue-600 hover:text-blue-800 underline'>Xem</a></td>"
                                        . "<td class='px-3 py-2 border text-center'><a href='{$url}' download class='text-blue-600 hover:text-blue-800 underline'>Tải xuống</a></td>"
                                        . "</tr>";
                                }
                                $table = "<div class='overflow-x-auto'><table class='min-w-full border border-gray-200 text-sm'>"
                                    . "<thead><tr>"
                                    . "<th class='px-3 py-2 border bg-gray-50 text-left'>Loại minh chứng</th>"
                                    . "<th class='px-3 py-2 border bg-gray-50 text-left'>Tên file</th>"
                                    . "<th class='px-3 py-2 border bg-gray-50 text-center'>Xem</th>"
                                    . "<th class='px-3 py-2 border bg-gray-50 text-center'>Tải xuống</th>"
                                    . "</tr></thead>"
                                    . "<tbody>{$rows}</tbody>"
                                    . "</table></div>";
                                return new \Illuminate\Support\HtmlString($table);
                            }),
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('role', 'center')->where('approval_status', 'pending');
            })
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Tên trung tâm')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('center.center_code')->label('Mã trung tâm'),
                Tables\Columns\TextColumn::make('center.name')->label('Tên trung tâm đầy đủ'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')->label('Ngày tạo'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('province')
                    ->label('Tỉnh/Thành')
                    ->relationship('center.province', 'name'),
            ])
            ->actions([
                Action::make('view')
                    ->label('Xem chi tiết')
                    ->url(fn(User $record) => route('filament.admin.resources.center-requests.view', $record))
                    ->color('gray'),
                Action::make('approve')
                    ->label('Duyệt')
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->update(['approval_status' => 'approved']);
                    })
                    ->color('success'),
                Action::make('reject')
                    ->label('Từ chối')
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->update(['approval_status' => 'rejected']);
                    })
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('approveSelected')
                        ->label('Duyệt các mục đã chọn')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $user) {
                                $user->update(['approval_status' => 'approved']);
                            }
                        })
                        ->color('success'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCenterRequests::route('/'),
            'view' => Pages\ViewCenterRequest::route('/{record}'),
            'edit' => Pages\EditCenterRequest::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'center.teachingContents',   // load nội dung giảng dạy
                'center.targets',            // load đối tượng (cái bạn hiển thị phía dưới)
                'center.company.province',
                'center.company.ward',
                'center.province',
                'center.ward',
                'center.centerType',
                'center.employees.educationLevel',
                'center.evidences',
            ]);
    }
}
