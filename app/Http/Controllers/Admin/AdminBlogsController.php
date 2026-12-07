<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminBlogsController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $blogs = $query->orderByDesc('publish_date')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $blog = new Blog([
            'status' => 'active',
            'publish_date' => now()->toDateString(),
            'author_name' => 'Pearlcon Editorial',
        ]);

        return view('admin.blogs.create', compact('blog'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?: $validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        Blog::create($validated);

        return redirect()->route('admin.blogs')->with('success', 'Blog post created successfully.');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $validated = $this->validateRequest($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?: $validated['title'], $blog->id);

        if ($request->hasFile('image')) {
            $this->deleteImageFile($blog->image);
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        $blog->update($validated);

        return redirect()->route('admin.blogs')->with('success', 'Blog post updated successfully.');
    }

    public function toggleStatus($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->status = $blog->status === 'active' ? 'inactive' : 'active';
        $blog->save();

        return back()->with('success', 'Blog status updated to ' . ucfirst($blog->status) . '.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $this->deleteImageFile($blog->image);
        $blog->delete();

        return redirect()->route('admin.blogs')->with('success', 'Blog post deleted successfully.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:120',
            'author_name' => 'nullable|string|max:120',
            'publish_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
    }

    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'blog-post';
        $slug = $base;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function uploadImage($file): string
    {
        $directory = public_path('uploads/blogs');
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/blogs/' . $filename;
    }

    private function deleteImageFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
