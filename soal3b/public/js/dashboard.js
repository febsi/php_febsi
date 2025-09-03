$.ajaxSetup({
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
});

// Load Rumah Sakit
function loadRumahSakit() {
    $.get('/api/rumah-sakit', function(data) {
        let tbody = '';
        let selectRS = '<option value="">Semua</option>';
        let formRS = '';
        data.forEach(rs => {
            tbody += `<tr>
                <td>${rs.id}</td>
                <td>${rs.nama_rumah_sakit}</td>
                <td>${rs.alamat}</td>
                <td>${rs.email}</td>
                <td>${rs.telepon}</td>
                <td><button class="btn btn-danger btn-sm deleteRS" data-id="${rs.id}">Hapus</button></td>
            </tr>`;
            selectRS += `<option value="${rs.id}">${rs.nama_rumah_sakit}</option>`;
            formRS += `<option value="${rs.id}">${rs.nama_rumah_sakit}</option>`;
        });
        $('#rumahSakitTable tbody').html(tbody);
        $('#filterRS').html(selectRS);
        $('#pasienForm select[name="rumah_sakit_id"]').html(formRS);
    });
}

// Load Pasien
function loadPasien(rs_id='') {
    let url = '/api/pasien';
    if(rs_id) url += '?rumah_sakit_id=' + rs_id;
    $.get(url, function(data) {
        let tbody = '';
        data.forEach(p => {
            tbody += `<tr>
                <td>${p.id}</td>
                <td>${p.nama_pasien}</td>
                <td>${p.alamat}</td>
                <td>${p.no_telepon}</td>
                <td>${p.rumah_sakit.nama_rumah_sakit}</td>
                <td><button class="btn btn-danger btn-sm deletePasien" data-id="${p.id}">Hapus</button></td>
            </tr>`;
        });
        $('#pasienTable tbody').html(tbody);
    });
}

// Initial load
loadRumahSakit();
loadPasien();

// Tambah Rumah Sakit
$('#rumahSakitForm').submit(function(e){
    e.preventDefault();
    $.post('/api/rumah-sakit', $(this).serialize(), function(){
        $('#addRumahSakitModal').modal('hide');
        loadRumahSakit();
    });
});

// Tambah Pasien
$('#pasienForm').submit(function(e){
    e.preventDefault();
    $.post('/api/pasien', $(this).serialize(), function(){
        $('#addPasienModal').modal('hide');
        loadPasien($('#filterRS').val());
    });
});

// Delete Rumah Sakit
$(document).on('click', '.deleteRS', function(){
    let id = $(this).data('id');
    if(confirm('Hapus Rumah Sakit ini?')) {
        $.ajax({
            url:'/api/rumah-sakit/'+id,
            type:'DELETE',
            success: function(){ loadRumahSakit(); loadPasien(); }
        });
    }
});

// Delete Pasien
$(document).on('click', '.deletePasien', function(){
    let id = $(this).data('id');
    if(confirm('Hapus Pasien ini?')) {
        $.ajax({
            url:'/api/pasien/'+id,
            type:'DELETE',
            success: function(){ loadPasien($('#filterRS').val()); }
        });
    }
});

// Filter Pasien by Rumah Sakit
$('#filterRS').change(function(){
    loadPasien($(this).val());
});
