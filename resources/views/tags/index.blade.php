@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Tags</h1>
    <a href="{{ route('tags.create') }}" class="btn btn-primary">Create Tag</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tags as $tag)
        <tr>
            <td>{{ $tag->name }}</td>
            <td>
                <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this tag?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="2">No tags found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
