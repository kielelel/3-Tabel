@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h4>Daftar Siswa</h4>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">+ Tambah Siswa</a>
  </div>
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($siswa as $i => $row)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $row->nama }}</td>
          <td>{{ $row->kelas }}</td>
          <td>
            <a href="{{ route('siswa.edit', $row->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
            <form action="{{ route('siswa.destroy', $row->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button type="submit" onclick="return confirm('Yakin?')" class="btn btn-danger btn-sm">🗑 Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
