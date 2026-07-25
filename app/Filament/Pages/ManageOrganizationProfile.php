<?php

namespace App\Filament\Pages;

use App\Models\OrganizationProfile;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageOrganizationProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Profil Himpunan';
    protected static ?string $title = 'Pengaturan Profil Himpunan';
    protected static ?string $navigationGroup = 'Manajemen Organisasi';

    protected static string $view = 'filament.pages.manage-organization-profile';

    public ?array $data = [];

    public function mount(): void
    {
        // Ambil data pertama, jika belum ada buat baris kosong
        $profile = OrganizationProfile::first() ?? OrganizationProfile::create([]);

        $data = $profile->toArray();

        // Mengamankan data mission agar selalu bernilai array untuk Repeater Filament
        if (!is_array($data['mission'] ?? null)) {
            if (is_string($data['mission'] ?? null)) {
                $data['mission'] = json_decode($data['mission'], true) ?? [];
            } else {
                $data['mission'] = [];
            }
        }

        // Isi form dengan data yang sudah diproses
        $this->form->fill($data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('logo')
                    ->label('Logo Himpunan')
                    ->image()
                    ->directory('profile'),

                Forms\Components\RichEditor::make('about_us')
                    ->label('Penjelasan tentang Himpunan')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('vision')
                    ->label('Visi')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Repeater::make('mission')
                    ->label('Misi Himpunan')
                    ->schema([
                        Forms\Components\TextInput::make('item')->label('Poin Misi')->required(),
                    ])
                    ->columnSpanFull(),

                Forms\Components\RichEditor::make('logo_philosophy')
                    ->label('Filosofi Logo')
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $profile = OrganizationProfile::first();

        $profile->update($data);

        Notification::make()
            ->title('Profil berhasil diperbarui!')
            ->success()
            ->send();
    }
}
