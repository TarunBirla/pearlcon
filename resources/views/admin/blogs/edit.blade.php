@extends('admin.layouts.app')

@section('title', 'Edit Blog')
@section('page_title', 'Edit Blog Post')

@section('content')
<div class="container-fluid p-0">
    <div class="card-custom">
        <div class="card-header-custom">
            <h5 class="m-0">Edit: {{ $blog->title }}</h5>
            <div class="d-flex gap-2">
                @if($blog->status === 'active')
                    <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary">View Live</a>
                @endif
                <a href="{{ route('admin.blogs') }}" class="btn btn-sm btn-light border">Back to Blogs</a>
            </div>
        </div>
        <div class="p-4">
            <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.blogs._form')

                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Update Blog Post</button>
                    <a href="{{ route('admin.blogs') }}" class="btn btn-light border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
