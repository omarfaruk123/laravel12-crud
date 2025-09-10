@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header page-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Edit Product: {{ $product->name }}
                </h4>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('products.update', $product->id) }}" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Product Name -->
                        <div class="col-md-8 mb-3">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Product Name"
                                       value="{{ old('name', $product->name) }}"
                                       required>
                                <label for="name"><i class="fas fa-tag"></i> Product Name</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Category -->
                        <div class="col-md-4 mb-3">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('category') is-invalid @enderror" 
                                       id="category" 
                                       name="category" 
                                       placeholder="Category"
                                       value="{{ old('category', $product->category) }}"
                                       list="category-suggestions">
                                <datalist id="category-suggestions">
                                    <option value="Electronics">
                                    <option value="Furniture">
                                    <option value="Home">
                                    <option value="Sports">
                                    <option value="Books">
                                    <option value="Clothing">
                                    <option value="Food">
                                    <option value="Toys">
                                </datalist>
                                <label for="category"><i class="fas fa-folder"></i> Category</label>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <div class="form-floating">
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      placeholder="Product Description"
                                      style="height: 120px">{{ old('description', $product->description) }}</textarea>
                            <label for="description"><i class="fas fa-align-left"></i> Product Description</label>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Price -->
                        <div class="col-md-4 mb-3">
                            <div class="form-floating">
                                <input type="number" 
                                       step="0.01" 
                                       min="0"
                                       class="form-control @error('price') is-invalid @enderror" 
                                       id="price" 
                                       name="price" 
                                       placeholder="Price"
                                       value="{{ old('price', $product->price) }}"
                                       required>
                                <label for="price"><i class="fas fa-dollar-sign"></i> Price ($)</label>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Stock -->
                        <div class="col-md-4 mb-3">
                            <div class="form-floating">
                                <input type="number" 
                                       min="0"
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" 
                                       name="stock" 
                                       placeholder="Stock Quantity"
                                       value="{{ old('stock', $product->stock) }}"
                                       required>
                                <label for="stock"><i class="fas fa-boxes"></i> Stock Quantity</label>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    @if($product->stock <= 5)
                                        <span class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Low Stock Alert!
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <div class="form-floating">
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="">Choose Status</option>
                                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Last Updated Info -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Last Updated:</strong> {{ $product->updated_at->format('F d, Y \a\t g:i A') }}
                        <br>
                        <strong>Created:</strong> {{ $product->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Product
                        </button>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> View Product
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection