@extends('layouts.admin-tailwind')

@section('page_title', 'Edit Package')

@section('content')
    <a href="{{ route('admin.packages') }}" style="display: inline-block; margin-bottom: 20px; color: var(--electric-blue); text-decoration: none; font-weight: 500;">← Back to Packages</a>
    
    <div class="admin-card">
            <form method="POST" action="{{ route('admin.packages.update', $package->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Package Name *</label>
                    <input type="text" id="name" name="name" placeholder="e.g., 1GB Bundle" value="{{ old('name', $package->name) }}" required>
                    @error('name') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Package description...">{{ old('description', $package->description) }}</textarea>
                    @error('description') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price (TZS) *</label>
                        <input type="number" id="price" name="price" step="1" placeholder="0" value="{{ old('price', $package->price) }}" required>
                        @error('price') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="data_amount">Data Amount (GB) *</label>
                        <input type="number" id="data_amount" name="data_amount" step="0.5" placeholder="0" value="{{ old('data_amount', $package->data_amount) }}" required>
                        @error('data_amount') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="validity_days">Validity (Days) *</label>
                        <input type="number" id="validity_days" name="validity_days" placeholder="30" value="{{ old('validity_days', $package->validity_days) }}" required>
                        @error('validity_days') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="active" {{ old('status', $package->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $package->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Update Package</button>
                    <a href="{{ route('admin.packages') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
