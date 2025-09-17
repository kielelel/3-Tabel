@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card border-primary">
      <div class="card-body text-center">
        <h5>Rekap Harian</h5>
        <p class="display-6">Rp {{ number_format($rekapHarian, 0, ',', '.') }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-success">
      <div class="card-body text-center">
        <h5>Rekap Mingguan</h5>
        <p class="display-6">Rp {{ number_format($rekapMingguan, 0, ',', '.') }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-warning">
      <div class="card-body text-center">
        <h5>Rekap Bulanan</h5>
        <p class="display-6">Rp {{ number_format($rekapBulanan, 0, ',', '.') }}</p>
      </div>
    </div>
  </div>
</div>
@endsection
