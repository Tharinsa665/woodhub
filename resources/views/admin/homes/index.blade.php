{{-- resources/views/admin/homes/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Home Sliders')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Home Page</h3>
        <!-- <a href="{{ route('admin.homes.create') }}" class="btn btn-primary">+ Add Slider</a> -->
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($homes as $home)
        <div class="card mb-4 shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="row g-0">
                {{-- Images Left --}}
                <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-2">
                    @php
                        $images = $home->images ?? [];
                        if (empty($images) && $home->image_link) {
                            $images = [['path' => $home->image_link]];
                        }
                    @endphp

                    @if(!empty($images))
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(array_slice($images, 0, 5) as $image)
                                <img src="{{ asset('storage/' . ($image['path'] ?? $image)) }}" 
                                     alt="Slider Image" 
                                     class="rounded shadow-sm"
                                     style="width: 140px; height: 100px; object-fit: cover;">
                            @endforeach
                      
                        </div>
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </div>

                {{-- Info Right --}}
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title mb-2">{{ Str::limit($home->heading, 50) }}</h5>
                        <p class="card-text text-muted mb-3">{{ Str::limit($home->sub_heading, 80) ?? '—' }}</p>
                        
                        <div class="mb-3">
                            <span class="badge bg-warning text-dark px-3 py-2">
                                {{ $home->btn_name }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.homes.edit', $home) }}" 
                               class="btn btn-outline-primary btn-sm px-3">
                                Edit
                            </a>
                            <!-- <form action="{{ route('admin.homes.destroy', $home) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this slider?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm px-3">
                                    Delete
                                </button>
                            </form> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-secondary text-center py-4">
            No sliders found.
        </div>
    @endforelse
</div>
@endsection
