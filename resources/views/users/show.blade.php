@extends('layouts.app')

@section('title', 'View User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header page-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-user"></i> User Details
                </h4>
                <div class="btn-group">
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Full Name</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <i class="fas fa-user text-primary me-2"></i>{{ $user->name }}
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Email Address</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <i class="fas fa-envelope text-primary me-2"></i>{{ $user->email }}
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Phone Number</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <i class="fas fa-phone text-primary me-2"></i>{{ $user->phone ?? 'Not provided' }}
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Status</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            @if($user->status == 'active')
                                <span class="badge bg-success">
                                    <i class="fas fa-check"></i> Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-pause"></i> Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted">Address</label>
                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light" style="min-height: 60px">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>{{ $user->address ?? 'Not provided' }}
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Created At</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <i class="fas fa-calendar text-primary me-2"></i>{{ $user->created_at->format('F d, Y \a\t g:i A') }}
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Last Updated</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light">
                            <i class="fas fa-clock text-primary me-2"></i>{{ $user->updated_at->format('F d, Y \a\t g:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection