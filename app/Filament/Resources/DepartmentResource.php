<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartmentResource\Pages;
use App\Filament\Resources\DepartmentResource\RelationManagers;
use App\Models\Department;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static ?string $navigationGroup = 'Manajemen Organisasi';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Bidang';
    protected static ?string $pluralModelLabel = 'Daftar Bidang dan Divisi';
    protected static ?string $modelLabel = 'Bidang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('cabinet_period_id')
                    ->relationship('cabinetPeriod', 'cabinet_name')
                    ->label('Periode Kabinet')
                    ->required(),

                Forms\Components\TextInput::make('name')
                    ->label('Nama Bidang / Divisi')
                    ->placeholder('Contoh: Bidang Humas ATAU Divisi Sosmas')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),


                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->readOnly()
                    ->dehydrated(),

                Forms\Components\Select::make('parent_id')
                    ->label('Induk Bidang')
                    ->helperText('Kosongkan jika ini adalah Bidang Utama (BPHI/Humas/Ekraf/KPSDM)')
                    ->relationship(
                        'parent',
                        'name',
                        fn($query) => $query->whereNull('parent_id')
                    )
                    ->searchable()
                    ->placeholder('Pilih Bidang Induk (Opsional)'),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi Singkat / Tupoksi')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bidang / Divisi')
                    ->searchable(),

                // Menampilkan nama Bidang Induk jika ada
                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Induk Bidang')
                    ->placeholder('— (Bidang Utama) —')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('cabinetPeriod.cabinet_name')
                    ->label('Kabinet'),
            ])
            ->filters([
                // Filter hanya Tampilkan Bidang Utama saja atau Divisi saja
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'bidang' => 'Bidang Utama',
                        'divisi' => 'Divisi Sub-Unit',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['value'] === 'bidang') {
                            $query->whereNull('parent_id');
                        } elseif ($data['value'] === 'divisi') {
                            $query->whereNotNull('parent_id');
                        }
                    }),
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
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
