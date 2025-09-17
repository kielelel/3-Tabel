@extends('layouts.app')

@section('content')
<h2>Rekap Mingguan</h2>
<table class="table table-bordered table-striped">
    <tr>
        <th>Tanggal</th>
        <th>Total Kas</th>
    </tr>
    @foreach($rekap as $row)
    <tr>
        <td>{{ $row->minggu }}</td>
        <td>Rp {{ number_format($row->total,0,',','.') }}</td>
    </tr>
    @endforeach
</table>
@endsection
