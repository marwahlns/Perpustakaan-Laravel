<!DOCTYPE html>
<html lang="id">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASTRAtech Library - Member Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 100%;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: bold;
            color: #2563eb;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #2563eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #6b7280;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #374151;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome-section {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .search-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #111827;
        }

        .search-container {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .filter-select {
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            min-width: 150px;
        }

        .filter-select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .books-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .books-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .books-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #111827;
        }

        .books-count {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .book-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .book-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .book-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.5rem;
        }

        .book-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .book-author {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .book-isbn {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .book-categories {
            margin-bottom: 1rem;
        }

        .category-tag {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .book-description {
            color: #6b7280;
            font-size: 0.9rem;
            line-height: 1.4;
            margin-bottom: 1rem;
        }

        .book-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .availability {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-available {
            background: #10b981;
        }

        .status-borrowed {
            background: #ef4444;
        }

        .status-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .text-available {
            color: #10b981;
        }

        .text-borrowed {
            color: #ef4444;
        }

        .no-books {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
            grid-column: 1 / -1;
        }

        .no-books-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .header-content {
                padding: 0 1rem;
            }

            .container {
                padding: 1rem;
            }

            .search-container {
                flex-direction: column;
            }

            .search-box {
                min-width: auto;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }

            .welcome-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">AT</div>
                <span>ASTRAtech Library</span>
            </div>
            <div class="user-info">
                @auth
                <span>Hi, <strong>{{ Auth::user()->name }}</strong></span>
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                @else
                <span>Hi, <strong>Guest</strong></span>
                <div class="user-avatar">G</div>
                @endauth

                <a href="{{ route('logout') }}" class="btn btn-primary">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="welcome-section">
            <h1 class="welcome-title">Selamat Datang di Perpustakaan Digital</h1>
            <p class="welcome-subtitle">Jelajahi koleksi buku terlengkap untuk mendukung pembelajaran Anda</p>
        </div>

        <div class="search-section">
            <h2 class="search-title">Cari Buku</h2>
            <div class="search-container">
                <div class="search-box">
                    <input type="text" class="search-input" placeholder="Cari berdasarkan judul atau penulis..." id="searchInput">
                    <div class="search-icon"><i class="bi bi-search"></i></div>
                </div>
                <select class="filter-select" id="categoryFilter" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="books-section">
            <div class="books-header">
                <h2 class="books-title">Koleksi Buku</h2>
                <div class="books-count">
                    Menampilkan <span id="booksCount">{{ $books->count() }}</span> dari <span id="totalBooks">{{ $books->count() }}</span> buku
                </div>
            </div>

            <div class="books-grid" id="booksContainer">
                @forelse ($books as $book)
                <div class="book-card"
                    data-categories="{{ $book->categories->pluck('id')->join(',') }}"
                    data-status="{{ $book->borrowed_count > 0 ? 'borrowed' : 'available' }}">

                    <h3 class="book-title">{{ $book->title }}</h3>

                    <div class="book-meta">
                        <div class="book-author">{{ $book->authors }}</div>
                        <div class="book-isbn">{{ $book->isbn }}</div>
                    </div>

                    <div class="book-categories">
                        @foreach ($book->categories as $category)
                        <span class="category-tag">{{ $category->name }}</span>
                        @endforeach
                    </div>

                    <p class="book-description">
                        {{ Str::limit($book->description, 120, '...') }}
                    </p>

                    <div class="book-status">
                        <div class="availability">
                            @if ($book->borrowed_count > 0)
                            <div class="status-dot status-borrowed"></div>
                            <span class="status-text text-borrowed">Dipinjam</span>
                            @else
                            <div class="status-dot status-available"></div>
                            <span class="status-text text-available">Tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <p>Tidak ada buku ditemukan.</p>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="pagination">
                {{ $books->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const booksContainer = document.getElementById('booksContainer');
        const booksCount = document.getElementById('booksCount');
        const totalBooks = document.getElementById('totalBooks');

        function filterBooks() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const selectedCategory = categoryFilter.value;
            const bookCards = booksContainer.querySelectorAll('.book-card');

            let visibleCount = 0;

            // Remove existing no-books message
            const existingNoBooks = document.querySelector('.no-books');
            if (existingNoBooks) {
                existingNoBooks.remove();
            }

            bookCards.forEach(card => {
                const title = card.querySelector('.book-title').textContent.toLowerCase();
                const author = card.querySelector('.book-author').textContent.toLowerCase();
                const categories = card.dataset.categories || '';

                // Check matches
                const matchesSearch = searchTerm === '' ||
                    title.includes(searchTerm) ||
                    author.includes(searchTerm);
                const matchesCategory = selectedCategory === '' ||
                    categories.includes(selectedCategory);

                // Show/hide card
                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            booksCount.textContent = visibleCount;

            // Show no books message
            if (visibleCount === 0) {
                const noBooksDiv = document.createElement('div');
                noBooksDiv.className = 'no-books';
                noBooksDiv.innerHTML = `
                    <div class="no-books-icon">📚</div>
                    <h3>Tidak ada buku yang ditemukan</h3>
                    <p>Coba ubah kata kunci pencarian atau filter Anda</p>
                `;
                booksContainer.appendChild(noBooksDiv);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterBooks);
        }

        if (categoryFilter) {
            categoryFilter.addEventListener('change', filterBooks);
        }

        if (totalBooks) {
            totalBooks.textContent = document.querySelectorAll('.book-card').length;
        }
    </script>
</body>

</html>