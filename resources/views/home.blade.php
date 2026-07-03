@extends('layouts.store')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="hero-tag">Fragrance Collection 2026</div>
            <h1>Temukan Aroma<br>yang Mendefinisikan Anda</h1>
            <p>Koleksi parfum premium pilihan — dari woody maskulin hingga floral feminin. Dibuat untuk mereka yang menghargai keanggunan.</p>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <a href="{{ route('shop.index') }}" class="btn btn-gold">Jelajahi Katalog</a>
                <a href="{{ route('shop.index', ['kategori' => $kategoris->first()?->id]) }}" class="btn btn-outline">Koleksi Terbaru</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-bottle"></div>
        </div>
    </div>
</section>

<section class="section" style="background:var(--bg-soft);">
    <div class="container">
        <div class="section-head">
            <div class="label">Kategori</div>
            <h2>Pilih Karakter Aroma Anda</h2>
        </div>
        <div class="cat-grid">
            @foreach($kategoris as $kat)
            <a href="{{ route('shop.index', ['kategori' => $kat->id]) }}" class="cat-card">
                <h3>{{ $kat->kategori }}</h3>
                <p>{{ $kat->produks_count }} parfum tersedia</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div class="label">Unggulan</div>
            <h2>Parfum Pilihan Kami</h2>
        </div>
        <div class="product-grid">
            @foreach($featured as $item)
            <a href="{{ route('shop.show', $item) }}" class="product-card">
                <div class="product-img" style="background-image:url('{{ $item->gambar_url }}')">
                    @if($item->diskon > 0)
                        <span class="product-badge">-{{ $item->diskon }}%</span>
                    @endif
                </div>
                <div class="product-body">
                    <div class="product-brand">{{ $item->merk }}</div>
                    <div class="product-name">{{ $item->nama }}</div>
                    <div class="product-meta">{{ $item->jenis }} · {{ $item->ukuran_ml }}ml</div>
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
        <div style="text-align:center;margin-top:3rem;">
            <a href="{{ route('shop.index') }}" class="btn btn-outline">Lihat Semua Parfum</a>
        </div>
    </div>
</section>
@endsection
