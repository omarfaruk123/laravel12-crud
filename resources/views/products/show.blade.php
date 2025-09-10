@extends('layouts.app')

@section('title', 'View Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header page-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-box"></i> Product Details
                </h4>
                <div class="btn-group">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Product Header -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h2 class="text-primary">{{ $product->name }}</h2>
                        @if($product->category)
                            <span class="badge bg-info fs-6 mb-2">
                                <i class="fas fa-folder"></i> {{ $product->category }}
                            </span>
                        @endif
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="h3 text-success mb-2">
                            <i class="fas fa-dollar-sign"></i>${{ number_format($product->price, 2) }}
                        </div>
                        @if($product->status == 'active')
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-check"></i> Active
                            </span>
                        @else
                            <span class="badge bg-secondary fs-6">
                                <i class="fas fa-pause"></i> Inactive
                            </span>
                        @endif
                    </div>
                </div>
                
                <!-- Stock Status Alert -->
                @if($product->stock <= 5)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Low Stock Alert!</strong> Only {{ $product->stock }} units remaining.
                    </div>
                @elseif($product->stock == 0)
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle"></i>
                        <strong>Out of Stock!</strong> This product is currently unavailable.
                    </div>
                @endif
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Description -->
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">
                                <i class="fas fa-align-left text-primary me-2"></i>Description
                            </label>
                            <div class="border rounded p-3 bg-light">
                                {{ $product->description ?? 'No description provided.' }}
                            </div>
                        </div>
                        
                        <!-- Price Details -->
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">
                                <i class="fas fa-dollar-sign text-primary me-2"></i>Pricing Information
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between">
                                    <span>Unit Price:</span>
                                    <span class="fw-bold text-success">${{ number_format($product->price, 2) }}</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span>Total Inventory Value:</span>
                                    <span class="fw-bold">${{ number_format($product->price * $product->stock, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Stock Information -->
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">
                                <i class="fas fa-boxes text-primary me-2"></i>Stock Information
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Available Quantity:</span>
                                    @if($product->stock > 10)
                                        <span class="badge bg-success fs-6">{{ $product->stock }} units</span>
                                    @elseif($product->stock > 0)
                                        <span class="badge bg-warning fs-6">{{ $product->stock }} units</span>
                                    @else
                                        <span class="badge bg-danger fs-6">Out of Stock</span>
                                    @endif
                                </div>
                                <div class="progress mt-2" style="height: 8px;">
                                    @php
                                        $maxStock = 100; // Assume max stock for progress bar
                                        $percentage = min(($product->stock / $maxStock) * 100, 100);
                                        $progressClass = $percentage > 50 ? 'bg-success' : ($percentage > 20 ? 'bg-warning' : 'bg-danger');
                                    @endphp
                                    <div class="progress-bar {{ $progressClass }}" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                                <small class="text-muted">Stock Level: {{ number_format($percentage, 1) }}%</small>
                            </div>
                        </div>
                        
                        <!-- Category & Status -->
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">
                                <i class="fas fa-tags text-primary me-2"></i>Category & Status
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Category:</span>
                                    @if($product->category)
                                        <span class="badge bg-info">{{ $product->category }}</span>
                                    @else
                                        <span class="text-muted">Not categorized</span>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Status:</span>
                                    @if($product->status == 'active')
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
                    </div>
                </div>
                
                <!-- Timestamps -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-2">
                                <i class="fas fa-calendar-plus text-primary"></i>
                                <small class="d-block text-muted">Created At</small>
                                <strong>{{ $product->created_at->format('F d, Y') }}</strong>
                                <br>
                                <small class="text-muted">{{ $product->created_at->format('g:i A') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-2">
                                <i class="fas fa-clock text-primary"></i>
                                <small class="d-block text-muted">Last Updated</small>
                                <strong>{{ $product->updated_at->format('F d, Y') }}</strong>
                                <br>
                                <small class="text-muted">{{ $product->updated_at->format('g:i A') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="d-flex justify-content-center gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> All Products
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product->id) }}" 
                          class="d-inline" onsubmit="return confirmDelete(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash"></i> Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection