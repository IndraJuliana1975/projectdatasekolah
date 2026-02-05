@extends('layouts.app')

@section('title','Data Siswa')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Siswa</h5>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
            + Tambah Siswa
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($data as $dt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dt->nis }}</td>
                    <td>{{ $dt->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $dt->nama }}</td>

                    <td>
                        @if($dt->jenis_kelamin == 'L')
                            <span class="badge bg-primary">Laki-laki</span>
                        @else
                            <span class="badge bg-danger">Perempuan</span>
                        @endif
                    </td>

                    <td>{{ $dt->alamat }}</td>
                    <td class="font-monospace">{{ $dt->no_telp }}</td>

                    <td class="text-center">
                        <a href="{{ route('siswa.edit', $dt->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('siswa.destroy', $dt->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>
    </div>
</div>
@endsection
