@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">Edit Data Kategori</div>
    <div class="card-body">
        <form action="/category/{{ $updated_kategori->id_category }}" method="POST">
            @method('PUT')
            @csrf
            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="category_name" class="form-control"
                            value="{{ old('category_name', $updated_kategori->category_name) }}">
                        @error('category_name')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" name="description"
                            style="height: 120px">{{ old('description', $updated_kategori->description) }}</textarea>
                        <label>Deskripsi Kategori</label>
                        @error('description')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 mt-3">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection