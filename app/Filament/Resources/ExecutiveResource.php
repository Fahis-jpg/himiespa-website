<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExecutiveResource\Pages;
use App\Filament\Resources\ExecutiveResource\RelationManagers;
use App\Models\Executive;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExecutiveResource extends Resource
{
    protected static ?string $model = Executive::class;

    protected static ?string $navigationGroup = 'Manajemen Organisasi';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Anggota';
    protected static ?string $pluralModelLabel = 'Daftar Anggota';
    protected static ?string $modelLabel = 'Anggota';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('department_id')
                    ->label('Bidang/Divisi')
                    ->relationship('department', 'name')
                    ->searchable() // Biar bisa diketik/dicari
                    ->preload()    // Memuat pilihan otomatis
                    ->required(),
                Forms\Components\Select::make('cabinet_period_id')
                    ->label('Kabinet')
                    ->relationship('cabinetPeriod', 'cabinet_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('npm')
                    ->label('NPM')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('position')
                    ->label('Jabatan')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('photo') // Sesuaikan nama kolom di database (misal: 'photo' atau 'foto')
                    ->label('Foto Pengurus')
                    ->image() // Menentukan bahwa yang diupload adalah gambar
                    ->directory('executives') // Tempat simpan file di storage
                    ->visibility('public')
                    ->maxSize(2048) // Maksimal ukuran file 2MB (opsional)
                    ->imageEditor()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('instagram_url')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('linkedin_url')
                    ->maxLength(255)
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('cabinetPeriod.cabinet_name')
                    ->label('Kabinet')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('department.name')
                    ->label('Bidang/Divisi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('npm')
                    ->label('NPM')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('instagram_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('linkedin_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListExecutives::route('/'),
            'create' => Pages\CreateExecutive::route('/create'),
            'edit' => Pages\EditExecutive::route('/{record}/edit'),
        ];
    }
}
