<?php

namespace App\Filament\Resources\Tugas\Widgets;

use Filament\Widgets\StatsOverviewWidget;

use Filament\Widgets\StatsOverviewWidget\Stat;


use App\Models\Tugas;

class TugasOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Tugas', Tugas::count())
                ->description('Semua data tugas')
                ->color('primary'),

            Stat::make('Tugas Selesai', Tugas::where('status', 'selesai')->count())
                ->description('Sudah dikerjakan')
                ->color('success'),

            Stat::make('Tugas Proses', Tugas::where('status', 'proses')->count())
                ->description('Sedang berjalan')
                ->color('warning'),

            Stat::make('Deadline Hari Ini', 
                Tugas::whereDate('deadline', now())->count()
            )
                ->description('Harus segera diselesaikan 😬')
                ->color('danger'),
        ];
    }
    public static function getWidgets(): array
{
    return [
        TugasOverview::class,
    ];
}
}