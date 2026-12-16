<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PendaftaranResource;
use App\Models\Pendaftaran;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendaftarTerbaruWidget extends BaseWidget
{
    protected static ?string $heading = 'Antrean Permohonan Masuk';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->query(
                Pendaftaran::query()
                    ->with(['vaksins'])
                    ->where('status_pendaftaran', 'Menunggu Verifikasi')
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('nomor_registrasi')
                    ->label('No. Registrasi')
                    ->weight('semibold')
                    ->color('primary')
                    ->extraAttributes(['class' => 'font-mono']),

                TextColumn::make('nama_paspor')
                    ->label('Nama Pemohon')
                    ->weight('medium'),

                TextColumn::make('tanggal_kunjungan')
                    ->label('Rencana Kunjungan')
                    ->date('d M Y')
                    ->badge()
                    ->color('info'),

                TextColumn::make('vaksins.nama_vaksin')
                    ->label('Layanan Vaksin')
                    ->badge()
                    ->color('success')
                    ->separator(', '),
            ])
            ->actions([
                Action::make('proses')
                    ->label('Buka Loket')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (): string => PendaftaranResource::getUrl('index'))
                    ->button()
                    ->size('xs')
                    ->color('warning'),
            ])
            ->emptyStateHeading('Belum Ada Antrean Menunggu')
            ->emptyStateDescription('Seluruh berkas permohonan yang masuk saat ini telah selesai diverifikasi')
            ->emptyStateIcon('heroicon-o-clipboard-document-check')
            ->paginated(false);
    }
}
