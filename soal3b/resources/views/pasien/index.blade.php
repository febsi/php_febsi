@extends('layouts.app')

@section('content')
<h2>Data Pasien</h2>

<!-- Filter Rumah Sakit -->
<div class="mb-3">
    <label>Filter Rumah Sakit</label>
    <select id="filter-rs" class="form-select">
        <option value="">-- Semua Rumah Sakit --</option>
    </select>
</div>

<!-- Form Tambah / Edit -->
<form id="form-pasien">
    <input type="hidden" id="pasien_id">
    <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" class="form-control" id="nama_pasien" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" class="form-control" id="alamat" required>
    </div>
    <div class="mb-3">
        <label>No Telepon</label>
        <input type="text" class="form-control" id="no_telepon" required>
    </div>
    <div class="mb-3">
        <label>Rumah Sakit</label>
        <select id="rumah_sakit_id" class="form-select" required></select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<hr>

<!-- Tabel Pasien -->
<table class="table table-bordered mt-3" id="table-pasien">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Rumah Sakit</th>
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

// Load daftar Rumah Sakit untuk dropdown dan filter
function loadRSOptions() {
    $.get('/api/rumah-sakit', function(data){
        let options = '<option value="">-- Pilih Rumah Sakit --</option>';
        data.forEach(rs => {
            options += `<option value="${rs.id}">${rs.nama_rumah_sakit}</option>`;
        });
        $('#rumah_sakit_id').html(options);
        $('#filter-rs').append(options);
    });
}
loadRSOptions();

// Load data pasien
function loadPasien(filterRS = '') {
    let url = '/api/pasien';
    if(filterRS) url += '?rumah_sakit_id=' + filterRS;

    $.get(url, function(data) {
        let tbody = '';
        data.forEach(p => {
            tbody += `<tr>
                <td>${p.id}</td>
                <td>${p.nama_pasien}</td>
                <td>${p.alamat}</td>
                <td>${p.no_telepon}</td>
                <td>${p.rumah_sakit.nama_rumah_sakit}</td>
                <td>
                    <button class="btn btn-sm btn-warning edit-pasien" data-id="${p.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-pasien" data-id="${p.id}">Hapus</button>
                </td>
            </tr>`;
        });
        $('#table-pasien tbody').html(tbody);
    });
}
loadPasien();

// Filter berdasarkan Rumah Sakit
$('#filter-rs').change(function() {
    loadPasien($(this).val());
});

// Submit form tambah/edit pasien
$('#form-pasien').submit(function(e){
    e.preventDefault();
    let id = $('#pasien_id').val();
    let url = id ? '/pasien/' + id : '/pasien';
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: {
            nama_pasien: $('#nama_pasien').val(),
            alamat: $('#alamat').val(),
            no_telepon: $('#no_telepon').val(),
            rumah_sakit_id: $('#rumah_sakit_id').val()
        },
        success: function(){
            loadPasien();
            $('#form-pasien')[0].reset();
            $('#pasien_id').val('');
        }
    });
});

// Edit pasien
$(document).on('click', '.edit-pasien', function() {
    let id = $(this).data('id');
    $.get('/pasien/' + id, function(p) {
        $('#pasien_id').val(p.id);
        $('#nama_pasien').val(p.nama_pasien);
        $('#alamat').val(p.alamat);
        $('#no_telepon').val(p.no_telepon);
        $('#rumah_sakit_id').val(p.rumah_sakit_id);
    });
});

// Delete pasien
$(document).on('click', '.delete-pasien', function() {
    if(confirm('Yakin ingin dihapus?')) {
        let id = $(this).data('id');
        $.ajax({
            url: '/pasien/' + id,
            type: 'DELETE',
            success: function(){
                loadPasien();
            }
        });
    }
});
</script>
@endsection
