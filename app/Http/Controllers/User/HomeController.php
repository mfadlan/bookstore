<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::with('category')->where('stock', '>', 0)->latest()->take(8)->get();
        $categories    = Category::withCount('books')->get();
        return view('user.home', compact('featuredBooks', 'categories'));
    }

    public function books(Request $request)
    {
        $query = Book::with('category')->where('stock', '>', 0);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('author', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $books      = $query->paginate(12);
        $categories = Category::all();
        return view('user.books', compact('books', 'categories'));
    }

    public function show($id)
    {
        $book         = Book::with('category')->findOrFail($id);
        $relatedBooks = Book::where('category_id', $book->category_id)
                            ->where('id', '!=', $id)->take(4)->get();
        return view('user.book-detail', compact('book', 'relatedBooks'));
    }

    public function about()
    {
        return view('user.about');
    }
}