@extends('layouts.app')

@section('title', 'Pengelolaan Elektronik')

@section('content')
<div class="container mt-4">
  <h4 class="text-center mb-4 fw-semibold">Daftar Produk Elektronik</h4>
  <table class="table table-striped align-middle shadow-sm">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $item)
      <tr>
        <td>{{ $item['id'] }}</td>
        <td>{{ $item['nama'] }}</td>
        <td>{{ $item['kategori'] }}</td>
        <td>{{ $item['stok'] }}</td>
        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection