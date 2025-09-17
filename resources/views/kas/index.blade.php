@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h4>Daftar Kas</h4>
    <a href="{{ route('kas.create') }}" class="btn btn-success btn-sm">+ Tambah Kas</a>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-hover">
      <thead class="table-success">
        <tr>
          <th>#</th>
          <th>Siswa</th>
          <th>Tanggal</th>
          <th>Jumlah</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kas as $i => $row)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $row->siswa->nama }}</td>
          <td>{{ $row->tanggal }}</td>
          <td>Rp {{ number_format($row->jumlah, 0, ',', '.') }}</td>
          <td>{{ $row->keterangan }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
