@extends('layouts.app')

@section('content')
<h1>Gallery</h1>
<a href="{{ route('galleries.create') }}">Add New Gallery</a>

<ul>
    @foreach ($galleries as $gallery)
        <li>
            <h3>{{ $gallery->title }}</h3>
            <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" width="100">
            <a href="{{ route('galleries.show', $gallery->id) }}">View</a>
            <a href="{{ route('galleries.edit', $gallery->id) }}">Edit</a>

            <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>
@endsection
