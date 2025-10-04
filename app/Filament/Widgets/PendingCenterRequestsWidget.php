<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingCenterRequestsWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()->where('role', 'center')->where('approval_status', 'pending')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Tên trung tâm')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('center.center_code')
                    ->label('Mã trung tâm'),
                Tables\Columns\TextColumn::make('center.name')
                    ->label('Tên trung tâm đầy đủ'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Ngày đăng ký')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Xem chi tiết')
                    ->url(fn(User $record) => route('filament.admin.resources.center-requests.view', $record))
                    ->color('gray'),
            ])
            ->heading('Yêu cầu đăng ký trung tâm chờ duyệt')
            ->emptyStateHeading('Không có yêu cầu nào chờ duyệt')
            ->emptyStateDescription('Tất cả yêu cầu đăng ký đã được xử lý.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
