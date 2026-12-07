@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="mb-3">
            <label class="form-label fw-semibold">Blog Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="blogTitle" class="form-control"
                   value="{{ old('title', $blog->title) }}" required placeholder="Enter blog headline...">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">URL Slug <small class="text-muted">(leave blank to auto-generate)</small></label>
            <input type="text" name="slug" id="blogSlug" class="form-control"
                   value="{{ old('slug', $blog->slug) }}" placeholder="e.g. industrial-mro-procurement-guide">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Short Excerpt / Summary</label>
            <textarea name="excerpt" rows="3" class="form-control"
                      placeholder="Short 1-2 sentence summary shown on blog listing cards...">{{ old('excerpt', $blog->excerpt) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Full Blog Content <span class="text-danger">*</span></label>
            <textarea name="content" rows="12" class="form-control" required
                      placeholder="Write the complete article here (supports plain text paragraphs or clean HTML tags)...">{{ old('content', $blog->content) }}</textarea>
            <small class="text-muted">Tip: Line breaks automatically format as paragraphs, or you can paste clean HTML (&lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;).</small>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="p-3 bg-light rounded border mb-3">
            <h6 class="fw-bold mb-3 text-dark">Publishing Settings</h6>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status', $blog->status) === 'active' ? 'selected' : '' }}>Active (Published)</option>
                    <option value="inactive" {{ old('status', $blog->status) === 'inactive' ? 'selected' : '' }}>Inactive (Draft / Hidden)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Publish Date <span class="text-danger">*</span></label>
                <input type="date" name="publish_date" class="form-control"
                       value="{{ old('publish_date', $blog->publish_date ? $blog->publish_date->format('Y-m-d') : now()->toDateString()) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>
                <input type="text" name="category" class="form-control"
                       value="{{ old('category', $blog->category) }}" placeholder="e.g. MRO Procurement, Oil & Gas">
            </div>

            <div class="mb-0">
                <label class="form-label fw-semibold">Author Name</label>
                <input type="text" name="author_name" class="form-control"
                       value="{{ old('author_name', $blog->author_name ?? 'Pearlcon Editorial') }}" placeholder="Pearlcon Editorial">
            </div>
        </div>

        <div class="p-3 bg-light rounded border">
            <h6 class="fw-bold mb-3 text-dark">Featured Image</h6>
            <input type="file" name="image" id="blogImageInput" class="form-control mb-2" accept="image/*">
            <small class="text-muted d-block mb-3">Recommended: 1200x630px (JPG, PNG, WEBP, max 4MB)</small>

            @if($blog->image)
                <div class="border rounded overflow-hidden bg-white p-1" id="imagePreviewWrap">
                    <img src="{{ asset($blog->image) }}" alt="Current Blog Image" id="imagePreview"
                         style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                </div>
            @else
                <div class="border rounded overflow-hidden bg-white p-1 d-none" id="imagePreviewWrap">
                    <img src="" alt="Image Preview" id="imagePreview"
                         style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('blogTitle');
    const slugInput = document.getElementById('blogSlug');
    const imgInput = document.getElementById('blogImageInput');
    const imgWrap = document.getElementById('imagePreviewWrap');
    const imgPreview = document.getElementById('imagePreview');

    let slugManuallyEdited = slugInput && slugInput.value.trim().length > 0;
    if (slugInput) {
        slugInput.addEventListener('input', function () {
            slugManuallyEdited = this.value.trim().length > 0;
        });
    }

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            if (!slugManuallyEdited) {
                slugInput.value = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        });
    }

    if (imgInput && imgWrap && imgPreview) {
        imgInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgWrap.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush
