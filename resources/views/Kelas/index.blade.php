@extends('layouts.app')

@section('title','Data Kelas')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Kelas</h5>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm">
            + Tambah Kelas
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($data as $dt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $dt->nama_kelas }}</td>
                    <td>
                        <span class="badge bg-info">{{ $dt->jurusan }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('kelas.edit',$dt->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('kelas.destroy',$dt->id) }}" method="POST" class="d-inline">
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
