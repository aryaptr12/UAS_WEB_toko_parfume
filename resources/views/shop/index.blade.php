@extends('layouts.store')

@section('title', 'Katalog')

@section('content')
<div class="page-hero">
    <div class="container">
        <h1>Katalog Parfum</h1>
        <p>Jelajahi koleksi fragrance premium kami</p>
    </div>
</div>

<div class="container shop-layout">
    <aside>
        <form action="{{ route('shop.index') }}" method="GET" class="search-box">
            <input type="text" name="q" placeholder="Cari parfum..." value="{{ request('q') }}">
        </form>

        <div class="filter-box">
            <h4>Kategori</h4>
            <ul class="filter-list">
                <li><a href="{{ route('shop.index') }}" class="{{ !$activeKategori ? 'active' : '' }}">Semua</a></li>
                @foreach($kategoris as $kat)
                <li>
                    <a href="{{ route('shop.index', ['kategori' => $kat->id]) }}"
                       class="{{ $activeKategori == $kat->id ? 'active' : '' }}">
                        {{ $kat->kategori }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </aside>

    <div>
        @if($produks->isEmpty())
            <p style="color:var(--muted);padding:3rem 0;text-align:center;">Belum ada parfum di kategori ini.</p>
        @else
        <div class="product-grid">
            @foreach($produks as $item)
            <a href="{{ route('shop.show', $item) }}" class="product-card">
                <div class="product-img" style="background-image:url('{{ $item->gambar_url }}')">
                    @if($item->diskon > 0)
                        <span class="product-badge">-{{ $item->diskon }}%</span>
                    @endif
                </div>
                <div class="product-body">
                    <div class="product-brand">{{ $item->merk }}</div>
                    <div class="product-name">{{ $item->nama }}</div>
                    <div class="product-meta">{{ $item->jenis }} · {{ $item->ukuran_ml }}ml · {{ $item->kategori?->kategori }}</div>
                    <div class="product-price">
                        <span class="price-now">Rp {{ number_format($item->harga_final, 0, ',', '.') }}</span>
                        @if($item->diskon > 0)
                            <span class="price-old">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
