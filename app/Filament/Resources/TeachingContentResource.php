<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeachingContentResource\Pages;
use App\Filament\Resources\TeachingContentResource\RelationManagers;
use App\Models\TeachingContent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TeachingContentResource extends Resource
{
    protected static ?string $model = TeachingContent::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Nội dung giảng dạy';
    protected static ?string $pluralModelLabel = 'Nội dung giảng dạy';
    protected static ?string $modelLabel = 'Nội dung giảng dạy';
    protected static ?string $navigationGroup = 'Danh mục';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('content_code')
                    ->label('Mã nội dung')
                    ->default(function () {
                        $last = \App\Models\TeachingContent::orderBy('id', 'desc')->first();
                        return $last ? str_pad($last->id + 1, 3, '0', STR_PAD_LEFT) : '001';
                    })
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->label('Tên nội dung')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('note')
                    ->label('Ghi chú')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('content_code')
                    ->label('Mã nội dung')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Tên nội dung')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('note')
                    ->label('Ghi chú')
                    ->limit(50)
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
            'index' => Pages\ListTeachingContents::route('/'),
            'create' => Pages\CreateTeachingContent::route('/create'),
            'edit' => Pages\EditTeachingContent::route('/{record}/edit'),
        ];
    }
}
