@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('contents')
<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <!-- Statistics Cards -->
        <div class="row">
          <div class="col-lg-3 col-sm-6">
            <div class="card">
              <div class="card-header bg-primary text-white">Total Categories</div>
              <div class="stat-widget-two card-body">
                <div class="stat-content">
                  <div class="stat-digit">{{ $jumlahCategoryTotal }}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <div class="card">
              <div class="card-header bg-success text-white">Total Books</div>
              <div class="stat-widget-two card-body">
                <div class="stat-content">
                  <div class="stat-digit">{{ $jumlahBukuTotal }}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <div class="card">
              <div class="card-header bg-warning text-white">On Loans</div>
              <div class="stat-widget-two card-body">
                <div class="stat-content">
                  <div class="stat-digit">{{ $onLoans }}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <div class="card">
              <div class="card-header bg-danger text-white">Books Available</div>
              <div class="stat-widget-two card-body">
                <div class="stat-content">
                  <div class="stat-digit">{{ $booksAvailable }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Loan Management Section -->
        <div class="row">
          <!-- Form Pinjam Buku Baru -->
          <div class="col-lg-5">
            <div class="card">
              <div class="card-header d-flex align-items-center" style="background: linear-gradient(135deg, #4facfe 0%, #6a11cb 100%);">
                <h5 class="card-title text-white mb-0">New Book Loan</h5>
              </div>
              <div class="card-body">
                <form id="loanForm" method="POST" action="{{ route('loan.store') }}">
                  @csrf

                  <div class="mb-3">
                    <label for="member_id" class="form-label">Member<span class="text-danger">*</span></label>
                    <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id">
                      <option value="">Select a member</option>
                      @foreach($members as $member)
                      <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->name }} - {{ $member->phone }}
                      </option>
                      @endforeach
                    </select>
                    @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="mb-3">
                    <label for="book_id" class="form-label">Book<span class="text-danger">*</span></label>
                    <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id">
                      <option value="">Select a book</option>
                      @foreach($books as $book)
                      <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->title }}
                      </option>
                      @endforeach
                    </select>
                    @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="row">
                    <div class="mb-3 col-6">
                      <label for="loan_date" class="form-label">Loan Date<span class="text-danger">*</span></label>
                      <input type="date"
                        class="form-control @error('loan_date') is-invalid @enderror" id="loan_date" name="loan_date" value="{{ old('loan_date') }}">
                      @error('loan_date')
                      <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="mb-3 col-6">
                      <label for="due_date" class="form-label">Return Date<span class="text-danger">*</span></label>
                      <input type="date"
                        class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date') }}">
                      @error('due_date')
                      <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="mb-3">
                    <label for="note" class="form-label">Note (Opsional)</label>
                    <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" placeholder="Add notes if needed">{{ old('note') }}</textarea>
                    @error('note')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle me-1"></i>Submit
                  </button>
                </form>
              </div>
            </div>
          </div>

          <!-- Daftar Peminjaman Aktif -->
          <div class="col-lg-7">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #4facfe 0%, #6a11cb 100%);">
                <div class="d-flex align-items-center">
                  <h5 class="card-title text-white mb-0">Loan Records</h5>
                </div>
                <span class="badge bg-primary">{{ count($activeLoans ?? []) }} Loans</span>
              </div>

              <div class="card-body">
                <div class="row" style="max-height: 500px; overflow-y: auto;">
                  @forelse($activeLoans as $loan)
                  @php
                  $daysLeft = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($loan->due_date)->startOfDay(), false);
                  $isLate = $daysLeft < 0;
                    @endphp

                    <div class="col-12">
                    <div class="card"
                      style=`border-color: {{ $isLate ? '#dc3545' : '#67ACE9' }}; box-shadow: 0 4px 8px rgba(0,0,0,0.15); border-radius: 10px; height: auto;`>
                      <div class="card-body d-flex align-items-start">
                        <div style=`flex-shrink: 0; width: 4px; background-color: {{ $isLate ? '#dc3545' : '#67ACE9' }}; height: 100%; border-radius: 4px;`></div>

                        <div style="padding-left: 15px; flex-grow:1;">
                          <h5 class="card-title mb-1">{{ $loan->member->name ?? 'N/A' }} ({{ $loan->member->phone ?? '-' }})</h5>
                          <p class="mb-1 text-muted" style="font-size: 14px;">
                            <i class="bi bi-book me-1"></i>
                            <strong>{{ $loan->book->title ?? 'N/A' }}</strong> - {{ $loan->book->authors ?? 'N/A' }}
                          </p>

                          <p class="mb-1 small" style="font-size: 13px;">
                            <i class="bi bi-calendar-week-fill"></i>
                            Loan: {{ \Carbon\Carbon::parse($loan->loan_at)->format('d M Y') }} |
                            Return: {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}
                          </p>

                          <p class="mb-1 small" style="font-size: 13px;">
                            @if($loan->returned_at)
                            <i class="bi bi-clock-fill me-1"></i>
                            Returned at: {{ \Carbon\Carbon::parse($loan->returned_at)->format('d M Y') }}
                            @else
                            @if($daysLeft > 0)
                            <i class="bi bi-clock-fill me-1"></i>
                            Remaining: {{ $daysLeft }} days
                            @elseif($daysLeft == 0)
                            <span class="text-warning">
                              <i class="bi bi-exclamation-triangle me-1"></i>
                              Due today
                            </span>
                            @else
                            <span class="text-danger">
                              <i class="bi bi-exclamation-circle me-1"></i>
                              Late: {{ abs($daysLeft) }} days
                            </span>
                            @endif
                            @endif
                          </p>

                          @if($loan->note)
                          <p class="mb-1 small text-muted" style="font-size: 12px;">
                            <i class="bi bi-sticky-fill me-1"></i>{{ $loan->note }}
                          </p>
                          @endif
                        </div>
                      </div>

                      <hr class="m-0 p-0" style=`border-color: {{ $isLate ? '#dc3545' : '#67ACE9' }};` />

                      <div class="card-footer d-flex justify-content-end align-items-center bg-white">
                        @if($isLate)
                        <span class="badge bg-danger me-3">Late</span>
                        @elseif($loan->returned_at)
                        <span class="badge bg-success me-3">Returned</span>
                        @else
                        <span class="badge bg-primary me-3">Active</span>
                        @endif

                        <div class="btn-group btn-group-sm">
                          @if(!$loan->returned_at)
                          <button type="button" class="btn btn-success return-book-btn" data-id="{{ $loan->id }}" title="Return Book">
                            <i class="bi bi-check-circle"></i> Return Book
                          </button>
                          @endif

                          <form id="return-loan-{{ $loan->id }}" action="{{ route('loan.return', ['id' => $loan->id]) }}" method="POST" style="display: none;">
                            @csrf
                            @method('POST')
                          </form>
                        </div>
                      </div>
                    </div>
                </div>

                @empty
                <div class="col-12">
                  <div class="alert alert-warning text-center">There are no active loans</div>
                </div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>
</main>

<style>
  .stat-widget-two .progress {
    height: 4px;
    margin-top: 10px;
  }

  .badge {
    font-size: 0.75em;
  }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  $('#loanForm').submit(function(e) {
    e.preventDefault();

    $.ajax({
      url: '{{ route("loan.store") }}',
      type: 'POST',
      dataType: 'json',
      data: $(this).serialize(),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        alert(response.message);
        window.location.href = '{{ route("home") }}';
      },
      error: function(xhr, status, error) {
        let errorMessage = 'Terjadi kesalahan tidak terduga.';
        try {
          const errorResponse = JSON.parse(xhr.responseText);
          if (errorResponse.message) {
            errorMessage = errorResponse.message;
          } else if (errorResponse.errors) {
            errorMessage = "Validasi gagal:\n";
            for (const field in errorResponse.errors) {
              errorMessage += errorResponse.errors[field].join("\n") + "\n";
            }
          }
        } catch (e) {
          errorMessage = xhr.responseText;
        }
        alert(errorMessage);
      }
    });
  });

  $(document).ready(function() {
    $('.return-book-btn').click(function() {
      const loanId = $(this).data('id');
      Swal.fire({
        title: 'Confirm Return',
        text: "Are you sure this book is returned?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, return it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $('#return-loan-' + loanId).submit();
        }
      })
    });
  });

  // Auto-calculate return date when loan date changes
  document.getElementById('loan_date').addEventListener('change', function() {
    const loanDate = new Date(this.value);
    const returnDate = new Date(loanDate);
    returnDate.setDate(returnDate.getDate() + 14);
    document.getElementById('return_date').value = returnDate.toISOString().split('T')[0];
  });
</script>

@endsection