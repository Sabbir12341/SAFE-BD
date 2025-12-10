@extends('layouts.app')

@section('content')
<h1>Add Gallery</h1>

<form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required>
    </div>

    <div>
        <label for="image">Image</label>
        <input type="file" name="image" id="image" required>
    </div>

    <button type="submit">Save</button>
</form>
@endsection
