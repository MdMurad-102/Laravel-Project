<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index(Request $request)
    {
        // $book = Book::paginate(20);
        // return view('books.index')->with('books', $book);
        if($request->has('search'))
        {
            $book = Book::where('title' , 'like' , '%'.$request->search.'%' )
            ->orWhere('author' , 'like' , '%'.$request->search.'%')->paginate(10) ; 
        }
        else{
            $book = Book::paginate(20);
        }
      
        return view('books.index')->with('books', $book);
    }
    public function show($id)
    {
        $book = Book::find($id);
        return view('books.show')->with('id', $book);
    }
    public function create(Request $request)
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'required | max:13' , 
            'stock'=>'numeric|integer|gte:0' , 
            'price'=>'numeric'
        ];
        $message = [
            'isbn.max' =>'maximum char is 13' ,
            'stock.gte' =>'negative number not accept',
            'price.numeric'=>'give numeric value' ,
        ];
        $request->validate($rules , $message) ; 
        Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }
    public function destroy(Request $request , $id)
    {
        $book = Book::find($id) ; 
        $book->delete() ; 
        return redirect()->route('books.index') ; 
    }

    public function update($id)
    {
        $book = Book::find($id) ; 
        return view('books.update')->with('book' , $book ) ; 
    }
    public function edit(Request $request  , $id)
    {
        $rules = [
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'required | max:13',
            'stock' => 'numeric|integer|gte:0',
            'price' => 'numeric'
        ];
        $message = [
            'isbn.max' => 'maximum char is 13',
            'stock.gte' => 'negative number not accept',
            'price.numeric' => 'give numeric value',
        ];

        $book =Book::find($id) ;
        $book->title = $request->title;
        $book->author = $request->author ; 
        $book->isbn = $request->isbn ; 
        $book->stock = $request->stock ; 
        $book->price = $request->price ;
        $book->save() ; 
        return redirect()->route('books.index') ; 
    }
}
    
