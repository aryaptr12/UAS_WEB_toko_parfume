@extends('layouts.admin')

@section('content')
<div class="box">
    <div class="box-header">
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalTambah">
            <i class="fa fa-plus"></i> Tambah Parfum
        </button>
        <button type="button" class="btn btn-danger" id="btnHapus">
            <i class="fa fa-trash"></i> Hapus
        </button>
        <button type="button" class="btn btn-info" id="btnBarcode">
            <i class="fa fa-barcode"></i> Cetak Barcode
        </button>
    </div>
    <div class="box-body table-responsive">
        <table id="tableProduk" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="30"><input type="checkbox" id="checkAll"></th>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Merk</th>
                    <th>Jenis</th>
                    <th>ml</th>
                    <th>Harga Jual</th>
                    <th>Diskon</th>
                    <th>Stok</th>
                    <th width="90"><i class="fa fa-gear"></i></th>
                </tr>
            </thead>
            <tbody>
                @foreach($produks as $index => $item)
                <tr>
                    <td><input type="checkbox" class="check-item" value="{{ $item->id }}"></td>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori?->kategori ?? '-' }}</td>
                    <td>{{ $item->merk ?? '-' }}</td>
                    <td>{{ $item->jenis ?? 'EDP' }}</td>
                    <td>{{ $item->ukuran_ml ?? 100 }}</td>
                    <td>{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $item->diskon }}%</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        <button type="button" class="btn btn-primary btn-xs btn-edit"
                            data-id="{{ $item->id }}"
                            data-nama="{{ $item->nama }}"
                            data-kategori="{{ $item->kategori_id }}"
                            data-merk="{{ $item->merk }}"
                            data-deskripsi="{{ $item->deskripsi }}"
                            data-jenis="{{ $item->jenis }}"
                            data-ukuran="{{ $item->ukuran_ml }}"
                            data-gambar="{{ $item->gambar }}"
                            data-harga-beli="{{ $item->harga_beli }}"
                            data-harga-jual="{{ $item->harga_jual }}"
                            data-diskon="{{ $item->diskon }}"
                            data-stok="{{ $item->stok }}"
                            data-toggle="modal" data-target="#modalEdit">
                            <i class="fa fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.produk.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus parfum ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<form id="formBulkDelete" action="{{ route('admin.produk.bulk-destroy') }}" method="POST" style="display:none;">@csrf</form>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.produk.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tambah Parfum</h4>
                </div>
                <div class="modal-body">@include('produk._fields')</div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-reply"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Parfum</h4>
                </div>
                <div class="modal-body">@include('produk._fields', ['idPrefix' => 'edit'])</div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-reply"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tableProduk').DataTable({ columnDefs: [{ orderable: false, targets: [0, 11] }] });
    $('#checkAll').on('change', function () { $('.check-item').prop('checked', $(this).is(':checked')); });
    $('#btnHapus').on('click', function () {
        var ids = $('.check-item:checked').map(function () { return $(this).val(); }).get();
        if (!ids.length) return alert('Pilih parfum yang ingin dihapus.');
        if (!confirm('Hapus ' + ids.length + ' parfum terpilih?')) return;
        var form = $('#formBulkDelete');
        form.find('input[name="ids[]"]').remove();
        ids.forEach(function (id) { form.append('<input type="hidden" name="ids[]" value="' + id + '">'); });
        form.submit();
    });
    $('#btnBarcode').on('click', function () {
        var ids = $('.check-item:checked').map(function () { return $(this).val(); }).get();
        if (!ids.length) return alert('Pilih parfum untuk cetak barcode.');
        alert('Cetak barcode untuk ' + ids.length + ' parfum terpilih.');
    });
    $('.btn-edit').on('click', function () {
        var d = $(this).data();
        $('#formEdit').attr('action', '/admin/produk/' + d.id);
        $('#editNama').val(d.nama);
        $('#editKategori').val(d.kategori);
        $('#editMerk').val(d.merk);
        $('#editDeskripsi').val(d.deskripsi);
        $('#editJenis').val(d.jenis);
        $('#editUkuran').val(d.ukuran);
        $('#editGambar').val(d.gambar);
        $('#editHargaBeli').val(d.hargaBeli);
        $('#editHargaJual').val(d.hargaJual);
        $('#editDiskon').val(d.diskon);
        $('#editStok').val(d.stok);
    });
});
</script>
@endpush
