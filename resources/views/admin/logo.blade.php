<div
    x-data="{}"
    class="bkk-brand-wrap"
    :class="($store.sidebar && !$store.sidebar.isOpen && $el.closest('.fi-sidebar')) ? 'bkk-brand-collapsed' : ''"
>
    <img
        src="{{ asset('images/bkksorong1.gif') }}"
        alt="Logo Kemenkes BKK Kelas II Sorong"
        class="bkk-brand-logo"
    >

    <div
        x-show="!$el.closest('.fi-sidebar') || ($store.sidebar ? $store.sidebar.isOpen : true)"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-cloak
        class="bkk-brand-text"
    >
        <span class="bkk-brand-title">SI-VAKSIN</span>
        <span class="bkk-brand-subtitle">BKK Kelas II Sorong</span>
    </div>
</div>
