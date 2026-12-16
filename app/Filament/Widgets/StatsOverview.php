<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PendaftaranResource;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $hariIni = Carbon::today();

        $totalDaftar        = Pendaftaran::count();
        $menungguVerifikasi = Pendaftaran::where('status_pendaftaran', 'Menunggu Verifikasi')->count();
        $disetujui          = Pendaftaran::where('status_pendaftaran', 'Disetujui')->count();
        $jadwalHariIni      = Pendaftaran::whereDate('tanggal_kunjungan', $hariIni)->count();

        $urlPendaftaran = PendaftaranResource::getUrl('index');

        return [
            Stat::make('Total Pendaftar', number_format($totalDaftar, 0, ',', '.') . ' Pemohon')
                ->icon('heroicon-o-users')
                ->description('Akumulasi seluruh permohonan masuk')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('primary')
                ->url($urlPendaftaran)
                ->extraAttributes(['class' => 'bkk-stat-primary']),

            Stat::make('Menunggu Verifikasi', number_format($menungguVerifikasi, 0, ',', '.') . ' Berkas')
                ->icon('heroicon-o-clock')
                ->description('Perlu pemeriksaan di loket')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('warning')
                ->url($urlPendaftaran)
                ->extraAttributes(['class' => 'bkk-stat-warning']),

            Stat::make('Kunjungan Hari Ini', number_format($jadwalHariIni, 0, ',', '.') . ' Pasien')
                ->icon('heroicon-o-calendar-days')
                ->description('Jadwal kedatangan hari ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info')
                ->url($urlPendaftaran)
                ->extraAttributes(['class' => 'bkk-stat-info']),

            Stat::make('Berkas Disetujui', number_format($disetujui, 0, ',', '.') . ' Pemohon')
                ->icon('heroicon-o-check-badge')
                ->description('Lolos verifikasi administrasi')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('success')
                ->url($urlPendaftaran)
                ->extraAttributes(['class' => 'bkk-stat-success']),
        ];
    }
}
