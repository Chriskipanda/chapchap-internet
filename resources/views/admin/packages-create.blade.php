@extends('layouts.admin-tailwind')

@section('title', 'Create Package - ChapChap Admin')
@section('page_title', 'Create Package')

@section('content')
<style>
    .form-container { max-width: 700px; margin: 0 auto; }
    .form-header { margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid var(--border-color); }
    .form-header h2 { font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 6px; font-family: 'Montserrat', sans-serif; background: linear-gradient(135deg, var(--electric-blue) 0%, var(--electric-blue-light) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .form-header p { color: var(--text-secondary); font-size: 14px; }
    .form-card { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 16px; padding: 32px; }
    .form-group { margin-bottom: 24px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-primary); font-size: 14px; }
    .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 10px; background: var(--bg-primary); color: var(--text-primary); font-size: 14px; transition: all 0.3s ease; font-family: inherit; }
    .form-group textarea { resize: vertical; min-height: 100px; }
    .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-tertiary); }
    .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: var(--electric-blue); box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .error-message { color: #EF4444; font-size: 12px; margin-top: 6px; display: flex; align-items: center; gap: 4px; }
    .form-group input.is-invalid, .form-group select.is-invalid, .form-group textarea.is-invalid { border-color: #EF4444; background-color: rgba(239, 68, 68, 0.05); }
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
    <a href="{{ route('admin.packages') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Packages</a>
    <div class="form-header"><h2><i class="fas fa-box" style="margin-right: 12px;"></i>Create New Package</h2><p>Add a new WiFi package to your catalog</p></div>
    <div class="form-card">
        <form method="POST" action="{{ route('admin.packages.store') }}">
            @csrf
            <div class="form-group"><label for="name">Package Name <span style="color: #EF4444;">*</span></label><input type="text" id="name" name="name" placeholder="e.g., 30 Minutes - 5Mbps" value="{{ old('name') }}" required class="{{ $errors->has('name') ? 'is-invalid' : '' }}">@error('name')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            <div class="form-group"><label for="description">Description</label><textarea id="description" name="description" placeholder="Package description..." class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>@error('description')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            <div class="form-row">
                <div class="form-group"><label for="price">Price (TZS) <span style="color: #EF4444;">*</span></label><input type="number" id="price" name="price" step="1" placeholder="0" value="{{ old('price') }}" required class="{{ $errors->has('price') ? 'is-invalid' : '' }}">@error('price')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
                <div class="form-group"><label for="data_amount">Data Amount (GB) <span style="color: #EF4444;">*</span></label><input type="number" id="data_amount" name="data_amount" step="0.5" placeholder="0" value="{{ old('data_amount') }}" required class="{{ $errors->has('data_amount') ? 'is-invalid' : '' }}">@error('data_amount')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            </div>
            <div class="form-row">
                <div class="form-group"><label for="duration_minutes">Duration (Minutes) <span style="color: #EF4444;">*</span></label><input type="number" id="duration_minutes" name="duration_minutes" placeholder="30" value="{{ old('duration_minutes') }}" required class="{{ $errors->has('duration_minutes') ? 'is-invalid' : '' }}">@error('duration_minutes')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
                <div class="form-group"><label for="speed_mbps">Speed (Mbps) <span style="color: #EF4444;">*</span></label><input type="number" id="speed_mbps" name="speed_mbps" placeholder="5" value="{{ old('speed_mbps') }}" required class="{{ $errors->has('speed_mbps') ? 'is-invalid' : '' }}">@error('speed_mbps')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            </div>
            <div class="form-row">
                <div class="form-group"><label for="validity_days">Validity (Days) <span style="color: #EF4444;">*</span></label><input type="number" id="validity_days" name="validity_days" placeholder="1" value="{{ old('validity_days') }}" required class="{{ $errors->has('validity_days') ? 'is-invalid' : '' }}">@error('validity_days')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
                <div class="form-group"><label for="status">Status <span style="color: #EF4444;">*</span></label><select id="status" name="status" required class="{{ $errors->has('status') ? 'is-invalid' : '' }}"><option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option></select>@error('status')<div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror</div>
            </div>
            <div class="button-group"><button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Create Package</button><a href="{{ route('admin.packages') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a></div>
        </form>
    </div>
</div>
@endsection
