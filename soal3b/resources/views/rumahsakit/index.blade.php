@extends('layouts.app')

@section('content')
<h2>Data Rumah Sakit</h2>

<!-- Form Tambah / Edit -->
<form id="form-rs">
    <input type="hidden" id="rs_id">
    <div class="mb-3">
        <label>Nama Rumah Sakit</label>
        <input type="text" class="form-control" id="nama_rumah_sakit" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" class="form-control" id="alamat" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" id="email" required>
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" class="form-control" id="telepon" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<hr>

<!-- Tabel Rumah Sakit -->
<table class="table table-bordered mt-3" id="table-rs">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama RS</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
@endsection

@section('scripts')
<script>
$.ajaxSetup({
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
});

// Load data
function loadRS() {
    $.get('/api/rumah-sakit', function(data) {
        let tbody = '';
        data.forEach(rs => {
            tbody += `<tr>
                <td>${rs.id}</td>
                <td>${rs.nama_rumah_sakit}</td>
                <td>${rs.alamat}</td>
                <td>${rs.email}</td>
                <td>${rs.telepon}</td>
                <td>
                    <button class="btn btn-sm btn-warning edit-rs" data-id="${rs.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-rs" data-id="${rs.id}">Hapus</button>
                </td>
            </tr>`;
        });
        $('#table-rs tbody').html(tbody);
    });
}
loadRS();

// Submit form tambah/edit
$('#form-rs').submit(function(e){
    e.preventDefault();
    let id = $('#rs_id').val();
    let url = id ? '/rumah-sakit/' + id : '/rumah-sakit';
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: {
            nama_rumah_sakit: $('#nama_rumah_sakit').val(),
            alamat: $('#alamat').val(),
            email: $('#email').val(),
            telepon: $('#telepon').val()
        },
        success: function(){
            loadRS();
            $('#form-rs')[0].reset();
            $('#rs_id').val('');
        }
    });
});

// Edit
$(document).on('click', '.edit-rs', function() {
    let id = $(this).data('id');
    $.get('/rumah-sakit/' + id, function(rs) {
        $('#rs_id').val(rs.id);
        $('#nama_rumah_sakit').val(rs.nama_rumah_sakit);
        $('#alamat').val(rs.alamat);
        $('#email').val(rs.email);
        $('#telepon').val(rs.telepon);
    });
});

// Delete
$(document).on('click', '.delete-rs', function() {
    if(confirm('Yakin ingin dihapus?')) {
        let id = $(this).data('id');
        $.ajax({
            url: '/rumah-sakit/' + id,
            type: 'DELETE',
            success: function(){
                loadRS();
            }
        });
    }
});
</script>
@endsection
