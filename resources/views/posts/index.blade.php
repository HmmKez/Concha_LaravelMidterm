@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Posts</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Post</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Tags</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>
                @foreach($post->tags as $tag)
                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                @endforeach
            </td>
            <td>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3">No posts found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
