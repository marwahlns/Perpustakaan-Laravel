@extends('layouts.app')
@section('title','Create User')
@section('contents')

<!-- Main -->
<main id="main" class="main">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Add User Form</h5>

      @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <form class="row g-3" action="{{ route('user.store') }}" method="post" id="userForm">
        @csrf

        <!-- Full Name -->
        <div class="col-md-6">
          <label for="name" class="form-label">Full Name<span class="text-danger">*</span></label>
          <input type="text"
            class="form-control @error('name') is-invalid @enderror"
            id="name"
            name="name"
            value="{{ old('name') }}"
            oninput="validateAlphabeticInput(this)">
          @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Email -->
        <div class="col-md-6">
          <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
          <input type="text"
            class="form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email') }}">
          @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Password -->
        <div class="col-md-6">
          <label for="password" class="form-label">Password<span class="text-danger">*</span></label>
          <input type="password"
            class="form-control @error('password') is-invalid @enderror"
            id="password"
            name="password">
          @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Phone -->
        <div class="col-md-6">
          <label for="phone" class="form-label">Phone<span class="text-danger">*</span></label>
          <input type="text"
            class="form-control @error('phone') is-invalid @enderror"
            id="phone"
            name="phone"
            value="{{ old('phone') }}">
          @error('phone')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Address -->
        <div class="col-md-6">
          <label for="address" class="form-label">Address<span class="text-danger">*</span></label>
          <input type="text"
            class="form-control @error('address') is-invalid @enderror"
            id="address"
            name="address"
            value="{{ old('address') }}">
          @error('address')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Role -->
        <div class="col-md-6">
          <label for="role" class="form-label">Role<span class="text-danger">*</span></label>
          <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">
            <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Select role --</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="librarian" {{ old('role') == 'librarian' ? 'selected' : '' }}>Librarian</option>
            <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>Member</option>
          </select>
          @error('role')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Buttons -->
        <div class="col-12 text-start">
          <a href="{{ route('user.index') }}" class="btn btn-secondary ms-2">Back</a>
          <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</main>
<!-- End - Main -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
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