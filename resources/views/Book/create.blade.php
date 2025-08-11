@extends('layouts.app')
@section('title', 'Create Book')
@section('contents')

<!-- Main -->
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Add Book Form</h5>            
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form class="row g-3" action="{{ route('book.store') }}" method="post" enctype="multipart/form-data" id="bookForm">
                @csrf

                <!-- Book Title -->
                <div class="col-12">
                    <label for="title" class="form-label">Book Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" oninput="validateAlphabeticInput(this)">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category Dropdown -->
                <div class="col-md-6">
                    <label for="id" class="form-label">Category<span class="text-danger">*</span></label>
                    <select class="form-control @error('categories') is-invalid @enderror" id="categories" name="categories[]" multiple>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ collect(old('categories'))->contains($category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('categories')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-md-6">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Authors -->
                <div class="col-md-6">
                    <label for="authors" class="form-label">Author<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('authors') is-invalid @enderror" id="authors" name="authors" value="{{ old('authors') }}" oninput="validateAlphabeticInput(this)">
                    @error('authors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ISBN -->
                <div class="col-md-6">
                    <label for="isbn" class="form-label">ISBN<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn') }}">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="text-start">
                    <a href="{{ route('book.index') }}" class="btn btn-secondary ms-2">Back</a>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script>
    document.getElementById('bookForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Loading...';
    });

    function validateAlphabeticInput(input) {
        input.value = input.value.replace(/[^A-Za-z ]/g, '');
    }
</script>

@endsection
