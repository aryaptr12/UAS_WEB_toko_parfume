@extends('layouts.admin')

@section('content')
<div class="box">
    <div class="box-header">
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalTambah">
            <i class="fa fa-plus"></i> Tambah Transaksi
        </button>
    </div>
    <div class="box-body table-responsive">
        <table id="tableTransaksi" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Supplier</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th width="100"><i class="fa fa-gear"></i></th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->supplier?->nama ?? '-' }}</td>
                    <td>{{ $item->produk?->nama ?? '-' }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>
                        <button type="button" class="btn btn-primary btn-xs btn-edit"
                            data-id="{{ $item->id }}"
                            data-supplier="{{ $item->supplier_id }}"
                            data-produk="{{ $item->produk_id }}"
                            data-qty="{{ $item->qty }}"
                            data-catatan="{{ $item->catatan }}"
                            data-toggle="modal" data-target="#modalEdit">
                            <i class="fa fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.transaksi.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.transaksi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tambah Transaksi</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label><b>Supplier</b></label>
                        <select name="supplier_id" class="form-control" required>
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label><b>Produk</b></label>
                        <select name="produk_id" class="form-control" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}">{{ $produk->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label><b>Qty</b></label>
                        <input type="number" name="qty" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label><b>Catatan</b></label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-reply"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Transaksi</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label><b>Supplier</b></label>
                        <select name="supplier_id" id="editSupplier" class="form-control" required>
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label><b>Produk</b></label>
                        <select name="produk_id" id="editProduk" class="form-control" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}">{{ $produk->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label><b>Qty</b></label>
                        <input type="number" name="qty" id="editQty" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label><b>Catatan</b></label>
                        <textarea name="catatan" id="editCatatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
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
    $('#tableTransaksi').DataTable();

    $('.btn-edit').on('click', function () {
        $('#formEdit').attr('action', '/admin/transaksi/' + $(this).data('id'));
        $('#editSupplier').val($(this).data('supplier'));
        $('#editProduk').val($(this).data('produk'));
        $('#editQty').val($(this).data('qty'));
        $('#editCatatan').val($(this).data('catatan'));
    });
});
</script>
@endpush
