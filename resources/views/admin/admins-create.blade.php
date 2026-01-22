@extends('layouts.admin-tailwind')

@section('title', 'Create Admin - ChapChap Admin')
@section('page_title', 'Create Admin')

@section('content')
<style>
    .form-container { max-width: 700px; margin: 0 auto; }
    .form-header { margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid var(--border-color); }
    .form-header h2 { font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 6px; font-family: 'Montserrat', sans-serif; background: linear-gradient(135deg, var(--electric-blue) 0%, var(--electric-blue-light) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .form-header p { color: var(--text-secondary); font-size: 14px; }
    .form-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; }
    .form-group { margin-bottom: 24px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-primary); font-size: 14px; }
    .form-group input, .form-group select { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); color: var(--text-primary); font-size: 14px; transition: all 0.3s ease; font-family: inherit; }
    .form-group input::placeholder { color: var(--text-tertiary); }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--electric-blue); box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .error-message { color: #EF4444; font-size: 12px; margin-top: 6px; display: flex; align-items: center; gap: 4px; }
    .form-group input.is-invalid, .form-group select.is-invalid { border-color: #EF4444; background-color: rgba(239, 68, 68, 0.05); }
    .button-group { display: flex; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border-color); }
    .btn { flex: 1; padding: 12px 24px; border-radius: 10px; border: none; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; }
    .btn-primary { background: linear-gradient(135deg, var(--electric-blue) 0%, var(--electric-blue-light) 100%); color: white; box-shadow: 0 4px 12px rgba(109, 40, 217, 0.2); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(109, 40, 217, 0.3); }
    .btn-secondary { background: var(--glass-bg); color: var(--text-secondary); border: 1px solid var(--border-color); }
    .btn-secondary:hover { background: rgba(109, 40, 217, 0.1); color: var(--electric-blue); border-color: var(--electric-blue); }
    .back-link { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px; color: var(--electric-blue); text-decoration: none; font-weight: 500; font-size: 14px; transition: all 0.3s ease; }
    .back-link:hover { gap: 10px; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } .button-group { flex-direction: column; } .btn { width: 100%; } }
</style>

<div class="form-container">
    <a href="{{ route('admin.admins') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Admins</a>
    <div class="form-header"><h2><i class="fas fa-user-plus" style="margin-right: 12px;"></i>Create Admin Account</h2><p>Add a new administrator to your system</p></div>
    <div class="form-card">
        <form method="POST" action="{{ route('admin.admins.store') }}">
            @csrf
            <div class="form-group"><label for="name">Full Name <span style="color: #EF4444;">*</span></label><input type="text" id="name" name="name" placeholder="e.g., John Doe" value="{{ old('name') }}" required class="{{ $errors->has('name') ? 'is-invalid' : '' }}">@error('name')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            <div class="form-group"><label for="email">Email Address <span style="color: #EF4444;">*</span></label><input type="email" id="email" name="email" placeholder="admin@example.com" value="{{ old('email') }}" required class="{{ $errors->has('email') ? 'is-invalid' : '' }}">@error('email')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            <div class="form-row">
                <div class="form-group"><label for="password">Password <span style="color: #EF4444;">*</span></label><input type="password" id="password" name="password" placeholder="Min 6 characters" required class="{{ $errors->has('password') ? 'is-invalid' : '' }}">@error('password')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
                <div class="form-group"><label for="role">Role <span style="color: #EF4444;">*</span></label><select id="role" name="role" required class="{{ $errors->has('role') ? 'is-invalid' : '' }}"><option value="">Select a role</option><option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>SuperAdmin</option><option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option><option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option></select>@error('role')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            </div>
            <div class="button-group"><button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Create Admin</button><a href="{{ route('admin.admins') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a></div>
        </form>
    </div>
</div>
@endsection
