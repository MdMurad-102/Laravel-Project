@extends('layout')

@section('page-content')
    <form method="post" action="{{ route('books.store') }}">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Book Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}">
            <div class="form-text text-danger">{{ $errors->first('title') }}</div>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" class="form-control" name="author">
            <div class="form-text">{{ $errors->first('author') }}</div>
        </div>
        <div class="mb-3">
            <label for="isbn" class="form-label">Isbn</label>
            <input type="text" class="form-control" name="isbn">
            <div class="form-text">{{ $errors->first('isbn') }}</div>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="text" class="form-control" name="stock">
            <div class="form-text">{{ $errors->first('stock') }}</div>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" class="form-control" name="price">
            <div class="form-text">{{ $errors->first('price') }}</div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

@endsection