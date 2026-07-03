@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="info-box" style="background:#1a1612;color:#e8d5a3;">
            <span class="info-box-icon" style="background:#c9a962;"><i class="fa fa-flask"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Parfum</span>
                <span class="info-box-number">{{ $totalProduk }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box" style="background:#1a1612;color:#e8d5a3;">
            <span class="info-box-icon" style="background:#8b7355;"><i class="fa fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Kategori</span>
                <span class="info-box-number">{{ $totalKategori }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box" style="background:#1a1612;color:#e8d5a3;">
            <span class="info-box-icon" style="background:#5a7a4a;"><i class="fa fa-gift"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jasa</span>
                <span class="info-box-number">{{ $totalJasa }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="info-box" style="background:#1a1612;color:#e8d5a3;">
            <span class="info-box-icon" style="background:#a04040;"><i class="fa fa-warning"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Stok Rendah</span>
                <span class="info-box-number">{{ $stokRendah }}</span>
            </div>
        </div>
    </div>
</div>

<div class="box box-solid" style="border-top:3px solid #c9a962;">
    <div class="box-header with-border">
        <h3 class="box-title">Selamat Datang di Laravel Parfum</h3>
    </div>
    <div class="box-body">
        <p>Kelola toko parfum Anda dari panel ini. Gunakan menu <strong>MASTER</strong> untuk mengatur kategori, jasa, dan koleksi parfum.</p>
        <a href="{{ route('home') }}" class="btn btn-default" target="_blank"><i class="fa fa-external-link"></i> Lihat Toko Online</a>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-success"><i class="fa fa-plus"></i> Kelola Parfum</a>
    </div>
</div>
@endsection
