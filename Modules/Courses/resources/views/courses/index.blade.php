<x-courses::layouts.master>
    <div style="max-width: 1100px; margin: 2rem auto; font-family: Arial, sans-serif;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <div>
                <h1 style="margin: 0; font-size: 2rem; color: #1f2937;">Courses</h1>
                <p style="margin: 0.5rem 0 0; color: #6b7280;">Manage all course records and actions.</p>
            </div>
            <a href="{{ route('courses.create') }}" style="background-color: #2563eb; color: white; text-decoration: none; padding: 0.75rem 1.25rem; border-radius: 0.5rem; font-weight: 600;">Create Course</a>
        </div>

        @if(session('success'))
            <div style="padding: 1rem 1.25rem; margin-bottom: 1.5rem; border-radius: 0.75rem; background-color: #ecfdf5; color: #166534; border: 1px solid #a7f3d0;">
                {{ session('success') }}
            </div>
        @endif

        <div style="overflow-x: auto; background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);">
            <table style="width: 100%; border-collapse: collapse; min-width: 740px;">
                <thead>
                    <tr style="background-color: #f9fafb; text-align: left; font-size: 0.95rem; color: #374151;">
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">ID</th>
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">Title</th>
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">Price</th>
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">Published</th>
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">Created</th>
                        <th style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 1rem 1.25rem; color: #111827;">{{ $course->id }}</td>
                            <td style="padding: 1rem 1.25rem; color: #111827;">{{ $course->title }}</td>
                            <td style="padding: 1rem 1.25rem; color: #111827;">${{ number_format($course->price, 2) }}</td>
                            <td style="padding: 1rem 1.25rem; color: #111827;">
                                @if($course->is_published)
                                    <span style="display: inline-flex; padding: 0.25rem 0.5rem; background: #dcfce7; color: #166534; border-radius: 9999px; font-size: 0.85rem;">Published</span>
                                @else
                                    <span style="display: inline-flex; padding: 0.25rem 0.5rem; background: #fee2e2; color: #991b1b; border-radius: 9999px; font-size: 0.85rem;">Draft</span>
                                @endif
                            </td>
                            <td style="padding: 1rem 1.25rem; color: #6b7280;">{{ $course->created_at?->format('Y-m-d') ?? '-' }}</td>
                            <td style="padding: 1rem 1.25rem; color: #111827;">
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                                    <a href="{{ route('courses.show', $course->id) }}" style="padding: 0.5rem 0.75rem; background: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem;">Show</a>
                                    <a href="{{ route('courses.edit', $course->id) }}" style="padding: 0.5rem 0.75rem; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem;">Edit</a>
                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display: inline-block; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this course?');" style="padding: 0.5rem 0.75rem; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 0.5rem; font-size: 0.9rem; cursor: pointer;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 1.5rem 1.25rem; text-align: center; color: #6b7280;">No courses found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end;">
            {{ $courses->links() }}
        </div>
    </div>
</x-courses::layouts.master>
