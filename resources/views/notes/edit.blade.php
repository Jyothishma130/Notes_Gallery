@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Edit Note</h2>

        <form action="{{ route('notes.update', $note) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" value="{{ $note->title }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="6" required>{{ $note->description }}</textarea>
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection