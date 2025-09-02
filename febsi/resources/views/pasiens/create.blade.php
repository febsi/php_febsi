<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Pasien</h3>
    <form method="POST" action="{{ route('pasien.update', $pasien->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pasien->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ $pasien->alamat }}" required>
        </div>
        <div class="mb-3">
            <label>No Telpon</label>
            <input type="text" name="no_telp" class="form-control" value="{{ $pasien->no_telp }}" required>
        </div>
        <div class="mb-3">
            <label>Rumah Sakit</label>
            <select name="rumah_sakit_id" class="form-control" required>
                @foreach($rumah_sakits as $rs)
                    <option value="{{ $rs->id }}" @if($pasien->rumah_sakit_id==$rs->id) selected @endif>{{ $rs->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
