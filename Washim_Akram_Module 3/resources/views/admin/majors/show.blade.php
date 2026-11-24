@extends('layouts.app')

@section('title', 'Major Details')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Major Details</h2>
            <p class="text-muted">View complete major information.</p>
        </div>

        <a href="{{ route('admin.majors.index') }}"
           class="btn btn-secondary">
            Back to Majors
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h4>{{ $major->name }}</h4>

            <hr>

            <p><strong>ID:</strong> {{ $major->id }}</p>

            <p><strong>Major Name:</strong> {{ $major->name }}</p>

            <p><strong>Slug:</strong> {{ $major->slug }}</p>

            <p><strong>Description:</strong><br>
                {{ $major->description ?: 'Not provided' }}
            </p>

            <p><strong>Overview:</strong><br>
                {{ $major->overview ?: 'Not provided' }}
            </p>

            <p><strong>Reasons to Choose:</strong><br>
                {{ $major->reasons ?: 'Not provided' }}
            </p>

            <p><strong>Status:</strong>
                @if($major->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </p>

            <p><strong>Created At:</strong>
                {{ $major->created_at?->format('d M Y, h:i A') }}
            </p>

            <p><strong>Updated At:</strong>
                {{ $major->updated_at?->format('d M Y, h:i A') }}
            </p>

            <a href="{{ route('admin.majors.edit', $major) }}"
               class="btn btn-warning">
                Edit Major
            </a>

        </div>
    </div>

</div>
@endsection
