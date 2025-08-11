<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $title = 'Dashboard';

        $user = auth()->user();
        $onLoansBookIds = Loan::whereNull('returned_at')->pluck('book_id');
        $books = Book::whereNull('deleted_at')
            ->whereNotIn('id', $onLoansBookIds)
            ->get();
        $members = User::where('role', 'member')->get();
        $activeLoans = Loan::with('member')
            ->orderByRaw('returned_at IS NOT NULL')
            ->orderBy('id', 'desc')
            ->get();


        $jumlahCategoryTotal = Category::whereNull('deleted_at')->count();
        $jumlahBukuTotal = Book::whereNull('deleted_at')->count();
        $onLoans = Loan::whereNull('returned_at')->count();
        $booksAvailable = $jumlahBukuTotal - $onLoans;

        return view('Dashboard.dashboard', compact(
            'title',
            'books',
            'activeLoans',
            'members',
            'jumlahCategoryTotal',
            'jumlahBukuTotal',
            'onLoans',
            'booksAvailable',
        ));
    }

    public function dashboard_member(Request $request)
    {
        $query = Book::with('categories')
            ->withCount(['loans as borrowed_count' => function ($q) {
                $q->whereNull('returned_at');
            }]);

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('authors', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $books = $query->paginate(10);

        $categories = Category::whereNull('deleted_at')->get();

        return view('dashboard.member', compact('books', 'categories'));
    }
}
