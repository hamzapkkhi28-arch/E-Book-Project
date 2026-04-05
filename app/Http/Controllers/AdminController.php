<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;


use App\Models\Order;
use App\Models\Essay;
use App\Models\Result;




class AdminController extends Controller
{
public function all_users()
{
    // Sirf users ko fetch karein, admin ko nahi
    $data = User::where('user_role', '0')->get();

    return view('admin.all_users', compact('data'));
}

public function delete_user($id)
{
    $data = User::find($id); // User ko ID se dhoondo
    $data->delete(); // Delete kar do

    // Wapis usi page par bhej do ek message ke saath
    return redirect()->back()->with('message', 'User deleted successfully!');
}



// category or book kai table ko link kar nai kai

public function add_book()
{
    $category = Category::all();
    return view('admin.add_book', compact('category'));
}


    // 5. Form ka data aur files database mein save karne ke liye
    public function upload_book(Request $request)
    {
        $book = new Book;

        $book->title = $request->title;
        $book->author = $request->author;
        $book->description = $request->description;
        $book->price = $request->price;
        $book->category = $request->category;
        $book->weight = $request->weight;

        // Image upload logic (public/book_covers folder mein jayegi)
        if($request->hasFile('image')) {
            $image = $request->image;
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('book_covers', $imagename);
            $book->cover_image = $imagename;
        }

        // PDF upload logic (public/book_pdfs folder mein jayegi)
        if($request->hasFile('pdf')) {
            $pdf = $request->pdf;
            $pdfname = time().'.'.$pdf->getClientOriginalExtension();
            $request->pdf->move('book_pdfs', $pdfname);
            $book->pdf_file = $pdfname;
        }

        $book->save();
        return redirect()->back()->with('message', 'Book Added Successfully!');
    }



    public function show_book()
{

    $books = Book::all();
    return view('admin.show_book', compact('books'));
}


public function delete_book($id)
{
    $data = Book::find($id);
    $data->delete();
    return redirect()->back()->with('message', 'Book Deleted Successfully!');
}

public function update_book($id) {
    $book = Book::find($id); // Book ka data
    $category = Category::all(); // Saari categories database se nikalna

    // 'compact' ya 'with' ke zariye dono variables bhejien
    return view('admin.update_book', compact('book', 'category'));
}

// edit books

public function edit_book_confirm(Request $request, $id)
{
    $book = Book::find($id);

    // Text data update ho raha hai
    $book->title = $request->title;
    $book->author = $request->author;
    $book->price = $request->price;
    $book->category = $request->category;
    $book->description = $request->description;

    // Agar Admin ne nayi Image select ki hai
    if($request->hasFile('image')) {
        $image = $request->image;
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $request->image->move('book_covers', $imagename);
        $book->cover_image = $imagename;
    }

    // Agar Admin ne naya PDF select kiya hai
    if($request->hasFile('pdf')) {
        $pdf = $request->pdf;
        $pdfname = time().'.'.$pdf->getClientOriginalExtension();
        $request->pdf->move('book_pdfs', $pdfname);
        $book->pdf_file = $pdfname;
    }

    $book->save(); // Database mein save kar diya

    return redirect('/show_book')->with('message', 'Book Updated Successfully!');
}

// Category

public function view_category()
{
    $data = Category::all();
    return view('admin.category', compact('data'));
}

public function add_category(Request $request)
{
    $category = new Category;
    $category->cat_title = $request->category;
    $category->save();
    return redirect()->back()->with('message', 'Category Added Successfully!');
}

public function delete_category($id)
{
    $data = Category::find($id);
    $data->delete();
    return redirect()->back();
}


// order ka kaam

public function view_orders()
{
    $orders = Order::all();
    return view('admin.view_orders', compact('orders'));
}

// Payment status 'Paid' karne ke liye
public function confirm_payment($id)
{
    $order = Order::find($id);
    $order->payment_status = 'paid';
    $order->save();

    return redirect()->back()->with('message', 'Payment Confirmed! User can now access the PDF.');
}

// essays

public function view_essays()
{
    $essays = Essay::all();
    return view('admin.view_essays', compact('essays'));
}

// essay result

public function add_marks(Request $request, $id)
{
    $essay = Essay::find($id);

    $result = new Result;
    $result->user_id = $essay->user_id;
    $result->user_name = $essay->user_name;
    $result->essay_topic = $essay->topic;
    $result->marks = $request->marks;
    $result->feedback = $request->feedback;
    $result->save();

    return redirect()->back()->with('message', 'Marks submitted successfully!');
}

}
