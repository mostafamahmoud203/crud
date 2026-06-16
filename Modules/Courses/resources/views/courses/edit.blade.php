<x-courses::layouts.master>
    <div style="max-width: 900px; margin: 2rem auto; font-family: Arial, sans-serif;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; gap:1rem;">
            <div>
                <h1 style="margin:0; font-size:2rem; color:#111827;">Edit Course</h1>
                <p style="margin:0.5rem 0 0; color:#6b7280;">Update course information.</p>
            </div>
            <a href="{{ route('courses.index') }}" style="padding:0.75rem 1.25rem; background:#f3f4f6; border:1px solid #d1d5db; border-radius:0.5rem; color:#111827; text-decoration:none;">Back to list</a>
        </div>

        @if ($errors->any())
            <div style="padding:1rem 1.25rem; margin-bottom:1.5rem; border-radius:0.75rem; background:#fef3c7; color:#92400e; border:1px solid #fde68a;">
                <strong style="display:block; margin-bottom:0.5rem;">Please fix the following errors:</strong>
                <ul style="margin:0; padding-left:1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.update', $course->id) }}" method="POST" style="background:#ffffff; border:1px solid #e5e7eb; border-radius:0.75rem; padding:1.5rem; box-shadow:0 1px 2px rgba(15,23,42,0.05);">
            @csrf
            @method('PUT')

            <label style="display:block; margin-bottom:0.5rem; color:#374151; font-weight:600;">Title</label>
            <input type="text" name="title" value="{{ old('title', $course->title) }}" placeholder="Enter course title" style="width:100%; padding:0.85rem 1rem; border:1px solid #d1d5db; border-radius:0.5rem; margin-bottom:1rem; font-size:1rem; color:#111827;" required>

            <label style="display:block; margin-bottom:0.5rem; color:#374151; font-weight:600;">Description</label>
            <textarea name="description" rows="5" placeholder="Enter course description" style="width:100%; padding:0.85rem 1rem; border:1px solid #d1d5db; border-radius:0.5rem; margin-bottom:1rem; font-size:1rem; color:#111827;">{{ old('description', $course->description) }}</textarea>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                    <label style="display:block; margin-bottom:0.5rem; color:#374151; font-weight:600;">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $course->price) }}" placeholder="0.00" style="width:100%; padding:0.85rem 1rem; border:1px solid #d1d5db; border-radius:0.5rem; font-size:1rem; color:#111827;" required>
                </div>
                <div>
                    <label style="display:block; margin-bottom:0.5rem; color:#374151; font-weight:600;">Published</label>
                    <select name="is_published" style="width:100%; padding:0.85rem 1rem; border:1px solid #d1d5db; border-radius:0.5rem; font-size:1rem; color:#111827;" required>
                        <option value="0" {{ old('is_published', $course->is_published) == 0 ? 'selected' : '' }}>Draft</option>
                        <option value="1" {{ old('is_published', $course->is_published) == 1 ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:0.75rem; flex-wrap:wrap;">
                <a href="{{ route('courses.index') }}" style="display:inline-flex; align-items:center; justify-content:center; padding:0.75rem 1.25rem; background:#f3f4f6; border:1px solid #d1d5db; border-radius:0.5rem; color:#111827; text-decoration:none;">Cancel</a>
                <button type="submit" style="display:inline-flex; align-items:center; justify-content:center; padding:0.75rem 1.25rem; background:#2563eb; color:#ffffff; border:none; border-radius:0.5rem; cursor:pointer; font-weight:600;">Save Changes</button>
            </div>
        </form>
    </div>
</x-courses::layouts.master>
