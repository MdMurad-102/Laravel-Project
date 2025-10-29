@extends('layout')

@section('page-content')
    <table class="table table-striped table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $id->id }}</td>
        </tr>
        <tr>
            <th>Title</th>
            <td>{{ $id->title }}</td>
        </tr>
        <tr>
            <th>Author</th>
            <td>{{ $id->author }}</td>
        </tr>
        <tr>
            <th>Isbn</th>
            <td>{{ $id->isbn }}</td>
        </tr>
        <tr>
            <th>Stock</th>
            <td>{{ $id->stock }}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>{{ $id->price }}</td>
        </tr>

    </table>
    <p class="text-center">
        <a class="btn btn-primary" href="{{ route('books.index') }}">Back</a>
    </p>



@endsection