<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\DB;

class KunjunganChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Kunjungan Pasien';
    protected static ?int $sort = 1; // Urutan tampil

    protected function getData(): array
    {
        $data = Kunjungan::select(
                DB::raw('DATE(tanggal_kunjungan) as tanggal'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kunjungan',
                    'data' => $data->pluck('jumlah'),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                ],
            ],
            'labels' => $data->pluck('tanggal'),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
