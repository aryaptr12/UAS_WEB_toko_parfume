@extends('layouts.store')

@section('title', $produk->nama)

@section('content')
<div class="container" style="padding-top:7rem;">
    <p style="font-size:0.8rem;color:var(--muted);margin-bottom:2rem;">
        <a href="{{ route('home') }}" style="color:var(--gold);">Beranda</a> /
        <a href="{{ route('shop.index') }}" style="color:var(--gold);">Katalog</a> /
        {{ $produk->nama }}
    </p>

    <div class="detail-grid">
        <div class="detail-img" style="background-image:url('{{ $produk->gambar_url }}')"></div>
        <div>
            <div class="detail-brand">{{ $produk->merk }}</div>
            <h1>{{ $produk->nama }}</h1>
            <div class="detail-tags">
                <span class="tag">{{ $produk->jenis }}</span>
                <span class="tag">{{ $produk->ukuran_ml }} ml</span>
                <span class="tag">{{ $produk->kategori?->kategori }}</span>
                <span class="tag">{{ $produk->kode }}</span>
            </div>
            <div class="detail-price">
                Rp {{ number_format($produk->harga_final, 0, ',', '.') }}
                @if($produk->diskon > 0)
                    <span class="price-old" style="font-size:1.2rem;margin-left:0.5rem;">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                @endif
            </div>
            <p class="detail-desc">{{ $produk->deskripsi ?? 'Parfum premium dengan aroma yang memukau dan tahan lama sepanjang hari.' }}</p>
            <a href="#" class="btn btn-gold" onclick="alert('Fitur pemesanan segera hadir!');return false;">Pesan Sekarang</a>
            <p class="detail-stok">{{ $produk->stok > 0 ? "Tersedia — {$produk->stok} unit" : 'Stok habis' }}</p>
        </div>
    </div>

    @if($related->isNotEmpty())
    <section class="section" style="padding-top:2rem;">
        <div class="section-head">
            <div class="label">Serupa</div>
            <h2>Mungkin Anda Suka</h2>
        </div>
        <div class="product-grid">
            @foreach($related as $item)
            <a href="{{ route('shop.show', $item) }}" class="product-card">
                <div class="product-img" style="background-image:url('{{ $item->gambar_url }}')"></div>
                <div class="product-body">
                    <div class="product-brand">{{ $item->merk }}</div>
                    <div class="product-name">{{ $item->nama }}</div>
                    <div class="product-price">
                        <span class="price-now">Rp {{ number_format($item->harga_final, 0, ',', '.') }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
