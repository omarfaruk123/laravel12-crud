@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header page-header">
                <h4 class="mb-0">
                    <i class="fas fa-user-edit"></i> Edit User: {{ $user->name }}
                </h4>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user->id) }}" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Name Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Full Name"
                                       value="{{ old('name', $user->name) }}"
                                       required>
                                <label for="name"><i class="fas fa-user"></i> Full Name</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Email Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       placeholder="Email Address"
                                       value="{{ old('email', $user->email) }}"
                                       required>
                                <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Password Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Password">
                                <label for="password"><i class="fas fa-lock"></i> Password (leave blank to keep current)</label>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Confirm Password Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="password" 
                                       class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Confirm Password">
                                <label for="password_confirmation"><i class="fas fa-lock"></i> Confirm Password</label>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Phone Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       placeholder="Phone Number"
                                       value="{{ old('phone', $user->phone) }}">
                                <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Status Field -->
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="">Choose Status</option>
                                    <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Address Field -->
                    <div class="mb-4">
                        <div class="form-floating">
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      placeholder="Address"
                                      style="height: 100px">{{ old('address', $user->address) }}</textarea>
                            <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update User
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection