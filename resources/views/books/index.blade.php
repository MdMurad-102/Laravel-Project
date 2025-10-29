@extends('layout')

@section('page-content')

    <div style="display: flex; justify-content: space-between; align-items: center;">
 
    <form action="{{ route('books.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" id="search" placeholder="Search" 
               class="form-control me-2" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

   
    <div>
        <a class="btn btn-success" href="{{ route('books.create') }}">Add Book</a>
    </div>
</div>
  <br>
    <table class="table table-striped table-bordered">
        <tr align="center">
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Details</th>
        </tr>
        @foreach ($books as $i)
            <tr align="center">

                <td>{{ $i->id }}</td>
                <td>{{ $i->title }}</td>
                <td>{{ $i->author }}</td>
                <td>
                    <a class="btn btn-primary" href="{{ route('books.show', ['id' => $i->id]) }}">Details</a>
                    <a class="btn btn-secondary" href="{{ route('books.update', $i->id) }}">Edit</a>
                    <form method="post" action="{{ route('books.delete', $i->id) }}" style="display:inline;"
                        onsubmit="return confirm('are you sure')">
                        @csrf
                        @method('DELETE')
                        <input class="btn btn-danger" type="submit" value="Delete">
                    </form>

                </td>

            </tr>
        @endforeach
    </table>
    {{ $books->links() }}

@endsection