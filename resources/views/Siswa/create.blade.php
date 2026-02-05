<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    @if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

    <div class="container">
    <h3>Tambah Siswa</h3>
    <form action="{{ route('siswa.store') }}" method="POST"> 
        @csrf
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="number" class="form-control" id="nis" name="nis">
        </div>
        <div class="mb-3">
    <label for="id_kelas" class="form-label">Kelas</label>
    <select name="id_kelas" id="id_kelas" class="form-control">
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama">
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
    <div class="form-check">
        <input class="form-check-input" 
               type="radio" 
               name="jenis_kelamin" 
               id="jk_l" 
               value="L">
        <label class="form-check-label" for="jk_laki">
            Laki-laki
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" 
               type="radio" 
               name="jenis_kelamin" 
               id="jk_p" 
               value="P">
        <label class="form-check-label" for="jk_perempuan">
            Perempuan
        </label>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control" id="alamat" name="alamat">
        </div>
        <div class="mb-3">
            <label for="no_telp" class="form-label">No HP</label>
            <input type="text" class="form-control" id="no_telp" name="no_telp">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>