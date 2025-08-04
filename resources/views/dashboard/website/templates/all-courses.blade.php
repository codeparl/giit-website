<div x-data="managecourses()" class="w-full mx-auto py-8 px-4">
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full ui table celled compact divide-y divide-gray-200">
            <thead class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                <tr>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Credits</th>
                    <th class="px-4 py-3">Level</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($courses as $index => $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">
                            @if ($course->image)
                                <img src="{{ $course->image }}" alt="Course Image"
                                    class="w-14 h-14 object-cover rounded border">
                            @else
                                <span class="text-gray-400 italic">No image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 font-medium">{{ $course->title }}</td>
                        <td class="px-4 py-2">{{ $course->code }}</td>
                        <td class="px-4 py-2">{{ $course->credits }}</td>
                        <td class="px-4 py-2 capitalize">{{ $course->level }}</td>
                        <td class="px-4 py-2">UGX {{ number_format($course->fee ?? 0) }}</td>
                        <td class="px-4 py-2">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $course->is_featured ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $course->is_featured ? 'YES' : 'NO' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 space-x-1">


                            <button @click="editCourse($event.target)" data-id="{{ $course->id }}"
                                class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                                Edit
                            </button>

                            <button @click="deleteCourse($event.target)" data-id="{{ $course->id }}"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-gray-500 italic">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
    function managecourses() {
        return {
            deleteCourse(button) {
                if (confirm('Are you sure you want to delete this course?')) {
                    button = button || event.target;

                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }

                    axios.post('admin/website/courses/delete?id=' + button.dataset.id)
                        .then((res) => {
                            button.classList.remove('loading');

                            // Reload the course list by triggering a refresh action (e.g., reload table)
                            document.querySelectorAll('.all-course').forEach(btn => {
                                btn.click();
                            });

                        }).catch(() => {
                            button.classList.remove('loading');
                            alert("Something went wrong while deleting the course.");
                        });
                }
            },

            editCourse(button) {
                button = button || event.target;

                if (!button.classList.contains('loading')) {
                    button.classList.add('loading');
                }

                axios.post('admin/website/courses/edit?id=' + button.dataset.id)
                    .then((res) => {
                        button.classList.remove('loading');
                        // Load the edit form or view into a content section
                        $('#content').html(res.data.view)
                    }).catch(() => {
                        button.classList.remove('loading');
                        //alert("Failed to load course for editing.");
                    });
            },


        }
    }
</script>
