<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Essay;
use App\Models\Order;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class WebController extends Controller
{
    function about(){
        return view('user.about');
    }

    function coming_soon(){
        return view('user.coming_soon');
    }

    function book(){
        return view('user.books');
    }
    function author(){
        return view('user.author');
    }
    function blog(){
        return view('user.blog');
    }
    function contact(){
        return view('user.contact');
    }
    function blog_single(){
        return view('user.blog_single');
    }

    // Yahan maine fix kiya hai taake Category wala filter chal sake
    public function books(Request $request)
    {
        $query = Book::query();

        // Agar user ne kisi Category button (jaise Cooking) par click kiya hai
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Data database se fetch karein
        $books = $query->get();

        return view('user.books', compact('books'));
    }

    public function book_details($id)
    {
        $book = Book::find($id);

        $order = null;
        if(Auth::id()){
            $order = Order::where('user_id', Auth::id())
                          ->where('book_id', $id)
                          ->first();
        }

        return view('user.book_details', compact('book', 'order'));
    }

    // order ka kaam

    public function place_order($id)
    {
        $user = Auth::user();
        $book = Book::find($id);

        $order = new Order;
        $order->user_id = $user->id;
        $order->book_id = $book->id;
        $order->book_title = $book->title;
        $order->price = $book->price;
        $order->payment_status = 'pending'; // Shuru mein pending rahega
        $order->save();

        return redirect()->back()->with('message', 'Order placed! Please wait for payment confirmation to access PDF.');
    }

    // essays

    public function essay_competition()
    {
        $topic = "The Future of Artificial Intelligence"; // Aap topic database se bhi la sakte hain
        return view('user.essay_page', compact('topic'));
    }

    public function submit_essay(Request $request)
    {
        $user = Auth::user();

        $essay = new Essay;
        $essay->user_id = $user->id;
        $essay->user_name = $user->name;
        $essay->topic = $request->topic;
        $essay->content = $request->content;
        $essay->save();

        // Essay submit karne ke baad message ke sath wapas bhejna
        return redirect()->back()->with('message', 'Aapka Essay kamyabi se submit ho gaya hai!');
    }

    // search books AND category filter
    public function search_books(Request $request)
    {
        // Ek fresh query start karein
        $query = Book::query();

        // 1. Agar user ne Search bar mein kuch likha hai
        if ($request->has('search') && $request->search != '') {
            $search_text = $request->search;
            $query->where(function($q) use ($search_text) {
                $q->where('title', 'LIKE', '%' . $search_text . '%')
                  ->orWhere('author', 'LIKE', '%' . $search_text . '%');
            });
        }

        // 2. Agar user ne kisi Category button par click kiya hai
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Data database se fetch karein
        $books = $query->get();

        // Wapis page par data bhej diya
        return view('user.books', compact('books')); 
    }

    // result

    public function view_my_result()
    {
        $results = Result::where('user_id', Auth::id())->get();
        return view('user.results', compact('results'));
    }

    // winner select

    public function winners()
    {
        // OrderBy marks 'desc' matlab sab se zyada marks wala top par
        $winners = Result::orderBy('marks', 'desc')->take(3)->get();

        return view('user.winners', compact('winners'));
    }

    // public function dashboard()
    // {
    //     $user_id = Auth::id();
    //     $my_essays = Essay::where('user_id', $user_id)->get();
    //     $my_results = Result::where('user_id', $user_id)->get();

    //     // Agar aapne orders table banaya hai to orders bhi fetch karein
    //     $my_orders = Order::where('user_id', $user_id)->get();

    //     return view('user.dashboard', compact('my_essays', 'my_results', 'my_orders'));
    // }

}