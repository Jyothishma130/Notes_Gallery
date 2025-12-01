@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>{{ $note->title }}</h2>
        <p>{{ $note->description }}</p>

        <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>

    </div>
@endsection