@extends('layouts.admin')

@section('content')
<div class="box">
    <div class="box-header">
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalTambah">
            <i class="fa fa-plus"></i> Tambah
        </button>
    </div>
    <div class="box-body">
        <table id="tableKategori" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th width="100"><i class="fa fa-gear"></i></th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        <button type="button" class="btn btn-primary btn-xs btn-edit"
                            data-id="{{ $item->id }}"
                            data-kategori="{{ $item->kategori }}"
                            data-toggle="modal" data-target="#modalEdit">
                            <i class="fa fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?')">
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

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tambah Kategori</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label><b>Kategori</b></label>
                        <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}" required>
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

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Kategori</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label><b>Kategori</b></label>
                        <input type="text" name="kategori" id="editKategori" class="form-control" required>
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
    $('#tableKategori').DataTable();

    $('.btn-edit').on('click', function () {
        var id = $(this).data('id');
        var kategori = $(this).data('kategori');
        $('#formEdit').attr('action', '/admin/kategori/' + id);
        $('#editKategori').val(kategori);
    });

    @if($errors->any() && old('_token'))
        $('#modalTambah').modal('show');
    @endif
});
</script>
@endpush
