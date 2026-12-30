@extends('layout')

@section('title', 'Detail Produk')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Detail Produk</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered mb-3">
            <tbody>
                <tr>
                    <th width="25%">ID</th>
                    <td>{{ $item['id'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Judul</th>
                    <td>{{ $item['title'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>$ {{ number_format((float) ($item['price'] ?? 0), 2) }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $item['category'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $item['description'] ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="d-flex gap-2">
            <a href="/items/{{ $item['id'] }}/edit" class="btn btn-warning">Edit</a>
            <a href="/items" class="btn btn-secondary">Kembali ke List</a>
        </div>
    </div>
</div>
@endsection