<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CenterTypeResource\Pages;
use App\Filament\Resources\CenterTypeResource\RelationManagers;
use App\Models\CenterType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CenterTypeResource extends Resource
{
    protected static ?string $model = CenterType::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Loại hình trung tâm';
    protected static ?string $pluralModelLabel = 'Loại hình trung tâm';
    protected static ?string $modelLabel = 'Loại hình trung tâm';
    protected static ?string $navigationGroup = 'Danh mục';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('type_code')
                    ->label('Mã loại hình')
                    ->default(function () {
                        $last = \App\Models\CenterType::orderBy('id', 'desc')->first();
                        return $last ? str_pad($last->id + 1, 3, '0', STR_PAD_LEFT) : '001';
                    })
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->label('Tên loại hình')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('circular')
                    ->label('Thông tư thực hiện')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type_code')
                    ->label('Mã loại hình')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Tên loại hình')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('circular')
                    ->label('Thông tư thực hiện')
                    ->searchable(),
                Tables\Columns\TextColumn::make('centers_count')
                    ->label('Số trung tâm')
                    ->counts('centers'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Ngày tạo')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListCenterTypes::route('/'),
            'create' => Pages\CreateCenterType::route('/create'),
            'edit' => Pages\EditCenterType::route('/{record}/edit'),
        ];
    }
}
