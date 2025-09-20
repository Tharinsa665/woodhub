{{-- resources/views/admin/products/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Product')

@section('content')
<h3 class="mb-3">Edit Product</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Please fix the errors below:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>
         <div class="col-md-12">
            <label class="form-label">Category *</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Price (LKR) *</label>
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Quantity *</label>
            <input type="number" min="0" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="form-control" required>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Replace Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <div class="form-text">Leave blank to keep current image.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label d-block">Current Image</label>
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="" class="img-thumbnail" style="width:120px;height:120px;object-fit:cover">
            @else
                <span class="text-muted">No image</span>
            @endif
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
