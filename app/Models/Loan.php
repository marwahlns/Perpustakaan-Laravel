<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    public $timestamps = false;
    
    protected $fillable = [
        'book_id',
        'librarian_id', 
        'member_id',
        'loan_at',
        'due_date',
        'returned_at',
        'note'
    ];

    // Relationship dengan model Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relationship dengan model User (librarian)
    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian_id');
    }

    // Relationship dengan model User (member/peminjam)
    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}