@extends('layouts.app')
@section('title','Create Category')
@section('contents')

<!-- Main -->
<main id="main" class="main">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Add Category Form</h5>

      {{-- Pesan sukses / error global --}}
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <form class="row g-3" action="{{ route('category.store') }}" method="post" id="categoryForm">
        @csrf

        <div class="col-12">
          <label for="name" class="form-label">
            Category Name <span style="color: red;">*</span>
          </label>
          <input 
            type="text" 
            class="form-control @error('name') is-invalid @enderror" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            oninput="validateAlphabeticInput(this)">
          @error('name')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>

        <div class="text-start">
          <a href="{{ route('category.index') }}" class="btn btn-secondary ms-2">Back</a>
          <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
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
  document.getElementById('categoryForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Loading...';
  });

  function validateAlphabeticInput(input) {
    input.value = input.value.replace(/[^A-Za-z ]/g, '');
  }
</script>

@endsection