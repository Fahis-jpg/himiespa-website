<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use App\Models\Executive;
use App\Models\Feedback;
use App\Models\Member;
use App\Models\Program;
use App\Models\WorkProgram;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Bidang/Divisi', Department::count())
                ->description('Bidang & Divisi Berjalan')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Total Pengurus/Anggota', Executive::count())
                ->description('Anggota kabinet Aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Program Kerja', Program::count())
                ->description('Proker periode ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 2, 10, 3, 15, 4, 17]) // Array angka untuk menggambar garis grafik
                ->color('success'),

            Stat::make('Feedback Masuk', Feedback::count())
                ->description('Pesan dari pengguna')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('danger'),
        ];
    }
}
