<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VaksinChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Permohonan Vaksin';
    protected static ?string $description = 'Proporsi permohonan masuk berdasarkan jenis layanan vaksin';
    protected static ?int $sort = 3;
    protected static string $view = 'filament.widgets.vaksin-chart';
    protected int | string | array $columnSpan = 1;
    protected static ?string $maxHeight = '260px';

    public function hasChartData(): bool
    {
        $datasets = $this->getCachedData()['datasets'] ?? [];
        $counts = $datasets[0]['data'] ?? [];

        return array_sum($counts) > 0;
    }

    protected function getData(): array
    {
        $dataVaksin = DB::table('vaksins')
            ->leftJoin('pendaftaran_vaksin', 'vaksins.id', '=', 'pendaftaran_vaksin.vaksin_id')
            ->select('vaksins.nama_vaksin', DB::raw('count(pendaftaran_vaksin.pendaftaran_id) as total'))
            ->groupBy('vaksins.id', 'vaksins.nama_vaksin')
            ->get();

        $labels = $dataVaksin->pluck('nama_vaksin')->toArray();
        $counts = $dataVaksin->pluck('total')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pemohon',
                    'data'  => $counts,
                    'backgroundColor' => [
                        '#0d9488',
                        '#0284c7',
                        '#d97706',
                        '#059669',
                        '#64748b',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'x' => [
                    'display' => false,
                ],
                'y' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
