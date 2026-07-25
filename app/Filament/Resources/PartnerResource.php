<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Models\Partner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;
    protected static ?string $navigationLabel = 'Partner & Sponsor';
    protected static ?string $modelLabel = 'Partner';
    protected static ?string $pluralModelLabel = 'Partner & Sponsor';
    protected static ?string $navigationGroup = 'Layanan & Usaha';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Partner / Media Partner')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Jenis Kerjasama')
                    ->options([
                        'media_partner' => 'Media Partner',
                        'sponsorship' => 'Sponsorship',
                        'institutional' => 'Instansi / Kampus',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('website_url')
                    ->label('Link Website / Social Media')
                    ->url(),

                Forms\Components\FileUpload::make('logo')
                    ->label('Logo Partner')
                    ->image()
                    ->directory('partners')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif / Tampilkan')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')->label('Logo'),
                Tables\Columns\TextColumn::make('name')->label('Nama Partner')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Jenis')->badge(),
                Tables\Columns\IconColumn::make('is_active')->label('Status')->boolean(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit' => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
