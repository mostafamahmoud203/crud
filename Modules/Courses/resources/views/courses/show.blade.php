<x-courses::layouts.master>
    <div style="max-width: 900px; margin: 2rem auto; font-family: Arial, sans-serif;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; gap:1rem;">
            <div>
                <h1 style="margin:0; font-size:2rem; color:#111827;">Course Details</h1>
                <p style="margin:0.5rem 0 0; color:#6b7280;">View the course information.</p>
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap; justify-content:flex-end;">
                <a href="{{ route('courses.index') }}" style="padding:0.75rem 1.25rem; background:#f3f4f6; border:1px solid #d1d5db; border-radius:0.5rem; color:#111827; text-decoration:none;">Back to list</a>
                <a href="{{ route('courses.edit', $course->id) }}" style="padding:0.75rem 1.25rem; background:#eff6ff; border:1px solid #bfdbfe; border-radius:0.5rem; color:#1d4ed8; text-decoration:none;">Edit</a>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e5e7eb; border-radius:0.75rem; padding:1.5rem; box-shadow:0 1px 2px rgba(15,23,42,0.05);">
            <div style="display:grid; gap:1.25rem;">
                <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <h2 style="margin:0 0 0.25rem; color:#111827; font-size:1.1rem;">Title</h2>
                        <p style="margin:0; color:#4b5563;">{{ $course->title }}</p>
                    </div>
                    <div style="text-align:right; min-width:160px;">
                        <h2 style="margin:0 0 0.25rem; color:#111827; font-size:1.1rem;">Price</h2>
                        <p style="margin:0; color:#4b5563;">${{ number_format($course->price, 2) }}</p>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <h2 style="margin:0 0 0.25rem; color:#111827; font-size:1.1rem;">Published</h2>
                        @if($course->is_published)
                            <span style="display:inline-flex; padding:0.25rem 0.75rem; background:#dcfce7; color:#166534; border-radius:9999px; font-size:0.9rem;">Published</span>
                        @else
                            <span style="display:inline-flex; padding:0.25rem 0.75rem; background:#fee2e2; color:#991b1b; border-radius:9999px; font-size:0.9rem;">Draft</span>
                        @endif
                    </div>
                    <div style="text-align:right; min-width:160px;">
                        <h2 style="margin:0 0 0.25rem; color:#111827; font-size:1.1rem;">Created</h2>
                        <p style="margin:0; color:#4b5563;">{{ $course->created_at?->format('Y-m-d H:i') ?? '-' }}</p>
                    </div>
                </div>

                <div style="border-top:1px solid #e5e7eb; padding-top:1.25rem;">
                    <h2 style="margin:0 0 0.5rem; color:#111827; font-size:1.1rem;">Description</h2>
                    <p style="margin:0; color:#4b5563; line-height:1.75; white-space:pre-line;">{{ $course->description ?: 'No description provided.' }}</p>
                </div>

                <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1rem;">
                    <a href="{{ route('courses.edit', $course->id) }}" style="padding:0.75rem 1.25rem; background:#eff6ff; border:1px solid #bfdbfe; border-radius:0.5rem; color:#1d4ed8; text-decoration:none;">Edit Course</a>
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Delete this course permanently?');" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding:0.75rem 1.25rem; background:#fee2e2; border:1px solid #fecaca; border-radius:0.5rem; color:#991b1b; cursor:pointer;">Delete Course</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-courses::layouts.master>
