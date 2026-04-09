<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ReviewController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // This applies the 'reviews' rate limiter only to the 'store' method
            new Middleware('throttle:reviews', only: ['store']),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Book $book)
    {
        return view('books.reviews.create', ['book' => $book]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'review' => 'required|min:5',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        $book->reviews()->create($data);

        return redirect()->route('books.show', $book)
            ->with('success', 'Review added successfully!');
    }

    // ... other methods (index, show, edit, etc.)
}