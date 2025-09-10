@extends('layouts.app')

@section('title', 'Create New Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header page-header">
                <h4 class="mb-0">
                    <i class="fas fa-plus-circle"></i> Create New Product
                </h4>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('products.store') }}" novalidate>
                    @csrf
                    
                    <div class="row">
                        <!-- Product Name -->
                        <div class="col-md-8 mb-3">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Product Name"
                                       value="{{ old('name') }}"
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
                                       value="{{ old('category') }}"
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
                                      style="height: 120px">{{ old('description') }}</textarea>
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
                                       value="{{ old('price') }}"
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
                                       value="{{ old('stock', 0) }}"
                                       required>
                                <label for="stock"><i class="fas fa-boxes"></i> Stock Quantity</label>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Product
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-calculate suggested price based on category (optional)
    document.getElementById('category').addEventListener('change', function() {
        const category = this.value;
        const priceField = document.getElementById('price');
        
        // Suggested prices by category
        const suggestedPrices = {
            'Electronics': 299.99,
            'Furniture': 199.99,
            'Home': 49.99,
            'Sports': 89.99,
            'Books': 24.99,
            'Clothing': 39.99,
            'Food': 12.99,
            'Toys': 29.99
        };
        
        if (suggestedPrices[category] && !priceField.value) {
            priceField.value = suggestedPrices[category];
        }
    });
</script>
@endpush
@endsection