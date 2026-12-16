<div class="bkk-topbar-start-wrap" x-data="{}">
    {{-- Tombol toggle sidebar desktop (ikon minimalis, tanpa panah melayang di sidebar) --}}
    <button
        type="button"
        class="bkk-desktop-sidebar-toggle"
        x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
        x-bind:title="$store.sidebar.isOpen ? 'Persempit menu samping' : 'Perluas menu samping'"
        x-bind:aria-expanded="$store.sidebar.isOpen"
        aria-label="Ubah tampilan menu samping"
    >
        <x-filament::icon
            icon="heroicon-o-bars-3-bottom-left"
            x-show="$store.sidebar.isOpen"
            class="bkk-toggle-icon"
        />
        <x-filament::icon
            icon="heroicon-o-bars-3"
            x-show="! $store.sidebar.isOpen"
            x-cloak
            class="bkk-toggle-icon"
        />
    </button>

    {{-- Identitas Instansi --}}
    <div class="bkk-topbar-identity" aria-label="Identitas Instansi">
        <span class="bkk-topbar-accent" aria-hidden="true"></span>
        <div class="bkk-topbar-copy">
            <div class="bkk-topbar-org">Balai Kekarantinaan Kesehatan Kelas II Sorong</div>
            <div class="bkk-topbar-dept">Kementerian Kesehatan Republik Indonesia</div>
        </div>
    </div>
</div>
