@extends('layout')

@section('title', 'Edit Produk')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Edit Data Produk</h4>
    </div>
    <div class="card-body">
        <form action="/items/{{ $item['id'] }}" method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Judul</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $item['title'] ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $item['price'] ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <input type="text" class="form-control" id="category" name="category" value="{{ $item['category'] ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ $item['description'] ?? '' }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Save</button>
                <a href="/items" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection