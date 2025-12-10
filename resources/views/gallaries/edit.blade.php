@extends('layouts.app')

@section('content')
<h1>Edit Gallery</h1>

<form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}" required>
    </div>

    <div>
        <label for="image">Image</label>
        <input type="file" name="image" id="image">
    </div>

    <button type="submit">Update</button>
</form>
@endsection
