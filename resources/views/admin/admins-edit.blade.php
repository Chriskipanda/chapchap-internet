@extends('layouts.admin-tailwind')

@section('page_title', 'Edit Admin')

@section('content')
    <a href="{{ route('admin.admins') }}" style="display: inline-block; margin-bottom: 20px; color: var(--electric-blue); text-decoration: none; font-weight: 500;">← Back to Admins</a>
    
    <div class="admin-card">
        <form method="POST" action="{{ route('admin.admins.update', $admin->id) }}">
            @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="e.g., John Doe" value="{{ old('name', $admin->name) }}" required>
                    @error('name') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="admin@example.com" value="{{ old('email', $admin->email) }}" required>
                    @error('email') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required>
                        <option value="">Select a role</option>
                        <option value="superadmin" {{ old('role', $admin->role) === 'superadmin' ? 'selected' : '' }}>SuperAdmin</option>
                        <option value="admin" {{ old('role', $admin->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ old('role', $admin->role) === 'manager' ? 'selected' : '' }}>Manager</option>
                    </select>
                    @error('role') <span style="color: #dc3545; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="admin-btn" style="background: var(--electric-blue); color: white; border: none;">Update Admin</button>
                    <a href="{{ route('admin.admins') }}" class="admin-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
