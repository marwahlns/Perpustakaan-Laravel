@extends('layouts.app')
@section('title', 'Book Menu')
@section('contents')

<main id="main" class="main">

    <div class="pagetitle section-header">
        <h1>Book</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Book</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="d-flex justify-content-between align-items-center mb-3 section-header">
            <!-- Create Button -->
            <a href="{{ route('book.create') }}" class="btn btn-primary">+ Create</a>

            <!-- Search Form  -->
            <form method="GET" action="{{ route('book.index') }}" class="mx-auto" style="max-width: 400px; flex: 1;">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by title or author" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                        <span class="visually-hidden">Search</span>
                    </button>
                </div>
            </form>
        </div>
        @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            @forelse($books as $items)
            <div class="col-lg-6 mb-4" key="{{ $items->id }}">
                <div class="card" style=`border-color: {{ $items->status == 1 ? '#67ACE9' : '#ccc' }}; box-shadow: 0 4px 8px rgba(0,0,0,0.2); height: auto; border-radius: 10px;`>
                    <div class="card-body d-flex align-items-start">
                        <div style="flex-shrink: 0; width: 2px; background-color: #ccc; height: 1px;"></div>
                        <!-- Book Details -->
                        <div style="padding-left: 15px;">
                            <button class="btn btn-link p-0 text-decoration-none">
                                <h5 class="card-title mb-1">{{ $items->title }}</h5>
                            </button>
                            <div class="mb-1" style="font-size: 12px;">
                                <span class="bg-primary me-2" style="padding: 2px;"></span>
                                <span>{{ $items->categories->pluck('name')->join(', ') }}</span>
                            </div>
                            <div class="mb-1">
                                <span style="font-size: 12px;">{{ $items->authors }} • {{ substr($items->isbn, 0, 3) . '-' . substr($items->isbn, 3, 3) . '-' . substr($items->isbn, 6, 4) . '-' . substr($items->isbn, 10, 2) . '-' . substr($items->isbn, 12, 1) }}</span>
                            </div>
                            <div>
                                <p class="card-text p-0 m-0 short-description" style="font-size: 12px; max-height: 75px; overflow: hidden; text-align: justify;">
                                    {{ Str::limit($items->description, 100, '...') }}
                                </p>
                                <p class="card-text p-0 m-0 full-description" style="font-size: 12px; display: none; text-align: justify;">
                                    {{ $items->description }}
                                </p>
                                <a href="#" class="btn btn-link text-decoration-none p-0 read-more" style="font-size: 12px;">Read More</a>
                            </div>
                        </div>
                    </div>

                    <hr class="m-0 p-0" style=`color: {{ $items->status == 1 ? '#67ACE9' : '#ccc' }};` />
                    <div class="card-footer d-flex justify-content-end align-items-center bg-white">                        
                        <div class="d-flex align-items-center">
                            <!-- Edit Button -->
                            <a href="{{ route('book.edit', ['id' => $items->id]) }}" class="text-warning me-3" title="Edit">
                                <i class="ri-edit-box-line" style="font-size: 1.5rem;"></i>
                            </a>

                            <!-- Delete Button -->
                            <a href="#" class="text-danger delete-btn" data-id="{{ $items->id }}" title="Delete">
                                <i class="bi bi-trash" style="font-size: 1.5rem;"></i>
                            </a>
                                
                        </div>

                        <!-- Delete Form -->
                        <form id="delete-row-{{ $items->id }}" action="{{ route('book.destroy', ['id' => $items->id]) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>

                    </div>

                </div>
            </div>
            @empty
            <div class="col-md-12">
                <div class="alert alert-warning text-center">No books found!</div>
            </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $books->links() }}
        </div>

    </section>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Delete button functionality
    document.querySelectorAll('a.delete-btn').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const bookId = this.getAttribute('data-id');

            Swal.fire({
                title: 'Delete Confirmation',
                text: 'Are you sure you want to delete this book?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-row-${bookId}`).submit();
                }
            });
        });
    });

    // Read More / Read Less functionality
    document.querySelectorAll('a.read-more').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const parent = this.closest('.card-body');
            const shortDescription = parent.querySelector('.short-description');
            const fullDescription = parent.querySelector('.full-description');

            if (fullDescription.style.display === 'none' || fullDescription.style.display === '') {
                shortDescription.style.display = 'none';
                fullDescription.style.display = 'block';
                this.textContent = 'Read Less';
            } else {
                shortDescription.style.display = 'block';
                fullDescription.style.display = 'none';
                this.textContent = 'Read More';
            }
        });
    });

    // Status Toggle functionality
    document.querySelectorAll('a.status-toggle').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const bookId = this.getAttribute('data-id');
            const currentStatus = this.getAttribute('data-status');
            const newStatus = currentStatus == 1 ? 0 : 1;
            const statusText = newStatus == 1 ? 'activate' : 'deactivate';

            Swal.fire({
                title: 'Are you sure you want to change the status?',
                text: `You are about to ${statusText} this book's status.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: `Yes, ${statusText} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `{{ url('/book/status') }}/${bookId}?status=${newStatus}`;
                }
            });
        });
    });
});
</script>


@endsection

