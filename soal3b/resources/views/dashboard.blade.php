<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
<div class="container mt-5">

    <h2>Data Rumah Sakit</h2>
    <form id="form-rs" class="mb-3">
        <input type="text" name="nama_rumah_sakit" placeholder="Nama RS" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telepon" placeholder="Telepon" required>
        <button type="submit" class="btn btn-primary">Tambah RS</button>
    </form>
    <table class="table table-bordered" id="table-rs">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>

    <h2>Data Pasien</h2>
    <label>Filter Rumah Sakit:</label>
    <select id="filter-rs" class="form-select mb-2">
        <option value="">Semua</option>
    </select>

    <form id="form-pasien" class="mb-3">
        <input type="text" name="nama_pasien" placeholder="Nama Pasien" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="text" name="no_telepon" placeholder="No Telepon" required>
        <select name="rumah_sakit_id" id="rs-select" required></select>
        <button type="submit" class="btn btn-primary">Tambah Pasien</button>
    </form>

    <table class="table table-bordered" id="table-pasien">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Rumah Sakit</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<script>
$.ajaxSetup({
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
});

// Load Rumah Sakit
function loadRS(){
    $.get('/api/rumah-sakit', function(data){
        let tbody = '', filter = '<option value="">Semua</option>', select = '';
        data.forEach(rs => {
            tbody += `<tr>
                <td>${rs.id}</td>
                <td>${rs.nama_rumah_sakit}</td>
                <td>${rs.alamat}</td>
                <td>${rs.email}</td>
                <td>${rs.telepon}</td>
                <td><button class="btn btn-danger btn-sm" onclick="deleteRS(${rs.id})">Hapus</button></td>
            </tr>`;
            filter += `<option value="${rs.id}">${rs.nama_rumah_sakit}</option>`;
            select += `<option value="${rs.id}">${rs.nama_rumah_sakit}</option>`;
        });
        $('#table-rs tbody').html(tbody);
        $('#filter-rs').html(filter);
        $('#rs-select').html(select);
    });
}

// Tambah RS
$('#form-rs').submit(function(e){
    e.preventDefault();
    $.post('/api/rumah-sakit', $(this).serialize())
        .done(() => {
            this.reset();
            loadRS();
        })
        .fail(err => alert('Gagal menambah RS: '+err.responseJSON.message));
});

// Hapus RS
function deleteRS(id){
    $.ajax({
        url:'/api/rumah-sakit/'+id,
        type:'DELETE',
        success: loadRS,
        error: err => alert('Gagal hapus RS: '+err.responseJSON.message)
    });
}

// Load Pasien
function loadPasien(rs_id=''){
    $.get('/api/pasien', {rumah_sakit_id: rs_id}, function(data){
        let tbody = '';
        data.forEach(p => {
            tbody += `<tr>
                <td>${p.id}</td>
                <td>${p.nama_pasien}</td>
                <td>${p.alamat}</td>
                <td>${p.no_telepon}</td>
                <td>${p.rumah_sakit.nama_rumah_sakit}</td>
                <td><button class="btn btn-danger btn-sm" onclick="deletePasien(${p.id})">Hapus</button></td>
            </tr>`;
        });
        $('#table-pasien tbody').html(tbody);
    });
}

// Tambah Pasien
$('#form-pasien').submit(function(e){
    e.preventDefault();
    $.post('/api/pasien', $(this).serialize())
        .done(() => {
            this.reset();
            loadPasien($('#filter-rs').val());
        })
        .fail(err => alert('Gagal menambah pasien: '+err.responseJSON.message));
});

// Hapus Pasien
function deletePasien(id){
    $.ajax({
        url:'/api/pasien/'+id,
        type:'DELETE',
        success: () => loadPasien($('#filter-rs').val()),
        error: err => alert('Gagal hapus pasien: '+err.responseJSON.message)
    });
}

// Filter Pasien
$('#filter-rs').change(function(){
    loadPasien($(this).val());
});

// Initial load
loadRS();
loadPasien();

</script>

</body>
</html>
