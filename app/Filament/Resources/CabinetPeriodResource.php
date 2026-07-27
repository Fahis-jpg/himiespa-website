<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CabinetPeriodResource\Pages;
use App\Filament\Resources\CabinetPeriodResource\RelationManagers;
use App\Models\CabinetPeriod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CabinetPeriodResource extends Resource
{
    protected static ?string $model = CabinetPeriod::class;

    protected static ?string $navigationGroup = 'Manajemen Organisasi';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Kabinet';
    protected static ?string $pluralModelLabel = 'Daftar Periode Kabinet';
    protected static ?string $modelLabel = 'Kabinet';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('cabinet_name')
                    ->label('Nama Kabinet')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('year')
                    ->label('Tahun Periode')
                    ->required(),
                Forms\Components\FileUpload::make('logo')
                    ->label('Logo Kabinet')
                    ->image()
                    ->disk('public')
                    ->directory('cabinets/logos')
                    ->maxSize(2048),
                Forms\Components\RichEditor::make('logo_philosophy')
                    ->label('Filosofi Logo')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('photo')
                    ->label('Foto Kabinet')
                    ->image()
                    ->disk('public')
                    ->directory('cabinets')
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi / Visi Misi')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular(),
                Tables\Columns\TextColumn::make('cabinet_name')
                    ->label('Nama kabinet')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun Periode'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListCabinetPeriods::route('/'),
            'create' => Pages\CreateCabinetPeriod::route('/create'),
            'edit' => Pages\EditCabinetPeriod::route('/{record}/edit'),
        ];
    }
}
