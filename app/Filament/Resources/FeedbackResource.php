<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackResource\Pages;
use App\Models\Feedback;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    // Mengubah ikon navigasi menjadi bentuk amplop/pesan agar lebih relevan
    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Manajemen Pesan';

    // Mematikan akses pembuatan data baru oleh admin
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Pengirim')
                    ->readOnly(),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->readOnly(),

                Forms\Components\TextInput::make('subject')
                    ->label('Subjek')
                    ->readOnly(),

                Forms\Components\Toggle::make('is_read')
                    ->label('Sudah Dibaca')
                    ->inline(false),

                Forms\Components\Textarea::make('message')
                    ->label('Isi Pesan')
                    ->readOnly()
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Pengirim')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_read')
                    ->label('Status Dibaca')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc') // Pesan terbaru selalu di atas
            ->filters([
                // Filter untuk memisahkan pesan yang sudah atau belum dibaca
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Status Dibaca')
                    ->trueLabel('Sudah Dibaca')
                    ->falseLabel('Belum Dibaca'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Lihat Detail'), // Ubah teks tombol dari 'Edit' ke 'Lihat Detail'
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFeedback::route('/'),
            'edit'  => Pages\EditFeedback::route('/{record}/edit'),
            // Route 'create' telah dihapus karena admin tidak menambah feedback secara manual
        ];
    }
}
