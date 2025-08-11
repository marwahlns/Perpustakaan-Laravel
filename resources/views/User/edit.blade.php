@extends('layouts.app')
@section('title','Edit User')
@section('contents')

<!-- Main -->
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">User Edit Form</h5>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form class="row g-3" action="{{ route('user.update', $users->id) }}" method="post" id="userForm">
                @method('PUT')
                @csrf
                <input type="hidden" name="id" value="{{ old('id', $users->id) }}">

                {{-- Full Name --}}
                <div class="col-md-6">
                    <label for="name" class="form-label">Full Name<span style="color: red;">*</span></label>
                    <input 
                        type="text" 
                        class="form-control @error('name') is-invalid @enderror" 
                        id="name" 
                        name="name"
                        value="{{ old('name', $users->name) }}" 
                        oninput="validateAlphabeticInput(this)">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <label for="email" class="form-label">Email<span style="color: red;">*</span></label>
                    <input 
                        type="text" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        name="email"
                        value="{{ old('email', $users->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone<span style="color: red;">*</span></label>
                    <input 
                        type="text" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        id="phone" 
                        name="phone"
                        value="{{ old('phone', $users->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="col-md-6">
                    <label for="address" class="form-label">Address<span style="color: red;">*</span></label>
                    <input 
                        type="text" 
                        class="form-control @error('address') is-invalid @enderror" 
                        id="address" 
                        name="address"
                        value="{{ old('address', $users->address) }}">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="col-md-6">
                    <label for="role" class="form-label">Role<span style="color: red;">*</span></label>
                    <select 
                        class="form-select @error('role') is-invalid @enderror" 
                        id="role" 
                        name="role">
                        <option value="" disabled {{ old('role', $users->role) ? '' : 'selected' }}>-- Select role --</option>
                        <option value="admin" {{ old('role', $users->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="librarian" {{ old('role', $users->role) == 'librarian' ? 'selected' : '' }}>Librarian</option>
                        <option value="member" {{ old('role', $users->role) == 'member' ? 'selected' : '' }}>Member</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="text-start">
                        <a href="{{ route('user.index') }}" class="btn btn-secondary ms-2">Back</a>
                        <button type="submit" id="submitBtn" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
<!-- End - Main -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<script>
    document.getElementById('userForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Loading...';
    });

    function validateAlphabeticInput(input) {
        input.value = input.value.replace(/[^A-Za-z ]/g, '');
    }
</script>
@endsection