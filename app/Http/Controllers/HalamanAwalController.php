<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Requests\DivisiStoreRequest;
use App\Http\Requests\DivisiUpdateRequest;
use Illuminate\Support\Facades\Session;

class HalamanAwalController extends Controller
{
       /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Manajemen Perpustakaan Digital';
    
        $totalBooks = Book::count(); 
        $totalCategories = Category::count(); 
    
        return view('HalamanAwal.halamanAwal', compact('title', 'totalBooks', 'totalCategories'));
    }
}