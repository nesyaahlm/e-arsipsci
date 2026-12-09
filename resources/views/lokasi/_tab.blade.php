@php
    $tabSampel = request()->routeIs('lokasi.sampel.*');
@endphp

<style>
    .lk-tab { display: inline-flex; gap: 6px; padding: 5px; background: #e3f1ee; border-radius: 14px; }
    .lk-tab__item { padding: 8px 18px; border-radius: 10px; font-weight: 600; font-size: .9rem; color: #1f5f55; text-decoration: none; }
    .lk-tab__item:hover { background: rgba(255, 255, 255, .6); color: #1f5f55; }
    .lk-tab__item.is-active { background: #fff; box-shadow: 0 1px 4px rgba(31, 95, 85, .18); }
</style>

<div class="mb-4">
    <nav class="lk-tab" aria-label="Jenis lokasi">
        <a href="{{ route('lokasi.index') }}" class="lk-tab__item {{ $tabSampel ? '' : 'is-active' }}" @if (! $tabSampel) aria-current="page" @endif>Lokasi Dokumen</a>
        <a href="{{ route('lokasi.sampel.index') }}" class="lk-tab__item {{ $tabSampel ? 'is-active' : '' }}" @if ($tabSampel) aria-current="page" @endif>Lokasi Sampel</a>
    </nav>
</div>