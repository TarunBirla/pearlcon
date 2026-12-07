@extends('admin.layouts.app')

@section('title', 'Manage Blogs')
@section('page_title', 'Blogs & Articles Management')

@section('content')
<div class="container-fluid p-0">

    <!-- Filters & Action Bar -->
    <div class="card-custom mb-4">
        <div class="p-3 p-md-4">
            <form method="GET" action="{{ route('admin.blogs') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label text-muted fs-12 fw-bold uppercase mb-1">Search Blogs</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Title, slug, category, excerpt..." value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label text-muted fs-12 fw-bold uppercase mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold">Filter</button>
                    <a href="{{ route('admin.blogs') }}" class="btn btn-sm btn-light border" title="Reset Filters">↻</a>
                </div>

                <div class="col-12 col-md-2 text-md-end">
                    <a href="{{ route('admin.blogs.create') }}" class="btn btn-sm btn-success w-100 fw-semibold">
                        + Add New Blog
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Blogs Listing Card -->
    <div class="card-custom">
        <div class="card-header-custom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="m-0">All Blog Posts</h5>
                <small class="text-muted">Total {{ $blogs->total() }} posts</small>
            </div>
            <a href="{{ route('blogs.index') }}" target="_blank" class="btn btn-sm btn-outline-secondary fw-semibold">
                View Frontend Blogs ↗
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light text-muted">
                    <tr>
                        <th style="width: 60px;">#ID</th>
                        <th style="width: 90px;">Image</th>
                        <th>Title &amp; Slug</th>
                        <th>Category</th>
                        <th>Publish Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td class="fw-bold text-secondary">#{{ $blog->id }}</td>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}"
                                         style="width: 68px; height: 46px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                                @else
                                    <span class="badge bg-light text-secondary border">No Image</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $blog->title }}</div>
                                <small class="text-muted">/blogs/{{ $blog->slug }}</small>
                            </td>
                            <td>
                                @if($blog->category)
                                    <span class="badge bg-light text-dark border">{{ $blog->category }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                {{ $blog->publish_date ? $blog->publish_date->format('M d, Y') : '—' }}
                            </td>
                            <td>
                                <form action="{{ route('admin.blogs.toggle', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm border-0 fw-bold rounded-pill px-3 py-1 {{ $blog->status === 'active' ? 'badge-status-responded' : 'badge-status-closed' }}"
                                        title="Click to toggle status">
                                        {{ $blog->status === 'active' ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    @if($blog->status === 'active')
                                        <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank"
                                           class="btn btn-sm btn-outline-secondary px-2 py-1" title="View on Site">View</a>
                                    @endif
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                                       class="btn btn-sm btn-outline-primary px-2 py-1">Edit</a>
                                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this blog post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <p class="m-0 fw-semibold">No blog posts found. Click "+ Add New Blog" to create your first article.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($blogs->hasPages())
            <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="text-muted fs-13">
                    Showing <strong>{{ $blogs->firstItem() }}</strong> to <strong>{{ $blogs->lastItem() }}</strong> of <strong>{{ $blogs->total() }}</strong> posts
                </div>
                <div>
                    {{ $blogs->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
