<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label><b>Nama Parfum</b></label>
            <input type="text" name="nama" id="{{ $idPrefix ?? '' }}Nama" class="form-control" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label><b>Merk</b></label>
            <input type="text" name="merk" id="{{ $idPrefix ?? '' }}Merk" class="form-control" placeholder="Laravel Parfum, Maison Luxe, dll">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label><b>Kategori</b></label>
            <select name="kategori_id" id="{{ $idPrefix ?? '' }}Kategori" class="form-control">
                <option value="">Pilih Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label><b>Jenis</b></label>
            <select name="jenis" id="{{ $idPrefix ?? '' }}Jenis" class="form-control">
                <option value="EDP">EDP</option>
                <option value="EDT">EDT</option>
                <option value="Parfum">Parfum</option>
                <option value="Body Mist">Body Mist</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label><b>Ukuran (ml)</b></label>
            <input type="number" name="ukuran_ml" id="{{ $idPrefix ?? '' }}Ukuran" class="form-control" value="100" min="1">
        </div>
    </div>
</div>
<div class="form-group">
    <label><b>Deskripsi Aroma</b></label>
    <textarea name="deskripsi" id="{{ $idPrefix ?? '' }}Deskripsi" class="form-control" rows="2" placeholder="Woody, floral, citrus..."></textarea>
</div>
<div class="form-group">
    <label><b>URL Gambar</b></label>
    <input type="url" name="gambar" id="{{ $idPrefix ?? '' }}Gambar" class="form-control" placeholder="https://...">
</div>
<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label><b>Harga Beli</b></label>
            <input type="number" name="harga_beli" id="{{ $idPrefix ?? '' }}HargaBeli" class="form-control" min="0" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label><b>Harga Jual</b></label>
            <input type="number" name="harga_jual" id="{{ $idPrefix ?? '' }}HargaJual" class="form-control" min="0" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label><b>Diskon (%)</b></label>
            <input type="number" name="diskon" id="{{ $idPrefix ?? '' }}Diskon" class="form-control" value="0" min="0" max="100">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label><b>Stok</b></label>
            <input type="number" name="stok" id="{{ $idPrefix ?? '' }}Stok" class="form-control" value="0" min="0">
        </div>
    </div>
</div>
