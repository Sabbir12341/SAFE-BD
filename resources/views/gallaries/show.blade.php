@extends('layouts.app')

@section('content')
<h1>{{ $gallery->title }}</h1>
<img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" width="300">
<a href="{{ route('galleries.edit', $gallery->id) }}">Edit</a>
<form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
@endsection
