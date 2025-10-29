@extends('layout')

@section('page-content')
    <form method="POST" action="{{ route('books.edit' , $book->id) }}">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Book Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title', $book->title) }}">
            <div class="form-text text-danger">{{ $errors->first('title') }}</div>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" class="form-control" name="author" value="{{ old('author', $book->author) }}">
            <div class="form-text text-danger">{{ $errors->first('author') }}</div>
        </div>

        <div class="mb-3">
            <label for="isbn" class="form-label">ISBN</label>
            <input type="text" class="form-control" name="isbn" value="{{ old('isbn', $book->isbn) }}">
            <div class="form-text text-danger">{{ $errors->first('isbn') }}</div>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="text" class="form-control" name="stock" value="{{ old('stock', $book->stock) }}">
            <div class="form-text text-danger">{{ $errors->first('stock') }}</div>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" class="form-control" name="price" value="{{ old('price', $book->price) }}">
            <div class="form-text text-danger">{{ $errors->first('price') }}</div>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection