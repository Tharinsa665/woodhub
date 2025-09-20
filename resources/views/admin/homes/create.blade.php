{{-- resources/views/admin/homes/index.blade.php --}}
@extends('layouts.admin') {{-- change to your admin layout --}}

@section('content')
<div class="container-fluid px-4">
    <h3 class="mb-3">Add Home Slider</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Please fix the errors below:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.homes.store') }}" method="POST" class="card p-4" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Heading *</label>
                <input type="text" name="heading" value="{{ old('heading') }}" class="form-control" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">Sub Heading *</label>
                <input type="text" name="sub_heading" value="{{ old('sub_heading') }}" class="form-control" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">Button Name *</label>
                <input type="text" name="btn_name" value="{{ old('btn_name') }}" class="form-control" required maxlength="15">
            </div>
            
            <div class="col-md-6">
                <label class="form-label">More Info Link</label>
                <input type="url" name="more_info_link" value="{{ old('more_info_link') }}" class="form-control" placeholder="https://example.com">
            </div>
            
            <div class="col-12">
                <label class="form-label">Images *</label>
                <input type="file" name="image_uploads[]" class="form-control" multiple accept="image/jpeg,image/png,image/jpg,image/gif" required>
                <div class="form-text">You can select multiple images. Max size per image: 4MB. Recommended: 1920x1080 pixels.</div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('admin.homes.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection