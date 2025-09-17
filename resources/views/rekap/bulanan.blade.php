@extends('layouts.app')

@section('content')
<h2>Rekap Bulanan</h2>
<table class="table table-bordered table-striped">
    <tr>
        <th>Tanggal</th>
        <th>Total Kas</th>
    </tr>
    @foreach($rekap as $row)
    <tr>
        <td>{{ $row->bulan }}</td>
        <td>Rp {{ number_format($row->total,0,',','.') }}</td>
    </tr>
    @endforeach
</table>
@endsection
