<div class="bkk-modal-files">
    <div class="bkk-modal-file-card">
        <div class="bkk-modal-file-info">
            <div class="bkk-modal-file-title">1. Tanda Terima Pendaftaran SINKARKES</div>
            <div class="bkk-modal-file-desc">Bukti registrasi resmi Kementerian Kesehatan</div>
        </div>
        @if ($urlTerima)
            <a href="{{ $urlTerima }}" target="_blank" rel="noopener noreferrer" class="bkk-modal-file-btn">
                <svg class="bkk-modal-file-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Buka Berkas
            </a>
        @else
            <span class="bkk-modal-file-missing">Belum diunggah</span>
        @endif
    </div>

    <div class="bkk-modal-file-card">
        <div class="bkk-modal-file-info">
            <div class="bkk-modal-file-title">2. Formulir Pendaftaran SINKARKES</div>
            <div class="bkk-modal-file-desc">Formulir rincian data pemohon vaksinasi</div>
        </div>
        @if ($urlForm)
            <a href="{{ $urlForm }}" target="_blank" rel="noopener noreferrer" class="bkk-modal-file-btn">
                <svg class="bkk-modal-file-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Buka Berkas
            </a>
        @else
            <span class="bkk-modal-file-missing">Belum diunggah</span>
        @endif
    </div>
</div>
