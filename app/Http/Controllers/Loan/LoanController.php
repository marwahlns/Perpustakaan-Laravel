<?php

namespace App\Http\Controllers\Loan;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:users,id',
            'book_id'   => 'required|exists:books,id',
            'loan_date' => 'required|date',
            'due_date'  => 'required|date|after_or_equal:loan_date',
            'note'      => 'nullable|string',
        ]);

        Loan::create([
            'book_id'      => $request->book_id,
            'librarian_id' => auth()->id(),
            'member_id'    => $request->member_id,
            'loan_at'      => $request->loan_date,
            'due_date'     => $request->due_date,
            'note'         => $request->note,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book loan has been created successfully.',
        ], 201);
    }

    public function return($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->returned_at) {
            return redirect()->back()->with('error', 'Book already returned.');
        }

        if ($loan->update(['returned_at' => now()])) {
            return redirect()->back()->with('success', 'Book successfully returned.');
        } else {
            return redirect()->back()->with('error', 'Failed to return book.');
        }
    }
}
