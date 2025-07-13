<div class="w-full mx-auto py-10 px-4">
    <h1 class="text-2xl font-bold mb-6">Student Testimonials</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Position</th>
                    <th class="px-4 py-3">Rating</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stories as $story)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <img src="{{ $story->image }}" alt="Image" class="w-10 h-10 rounded-full object-cover">
                        </td>
                        <td class="px-4 py-2 font-medium">{{ $story->name }}</td>
                        <td class="px-4 py-2">{{ $story->position }}</td>
                        <td class="px-4 py-2">{{ $story->rating }}/5</td>
                        <td class="px-4 py-2">
                            @if ($story->is_featured)
                                <span class="text-green-600 font-semibold">Yes</span>
                            @else
                                <span class="text-gray-400">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <!-- Edit Button with Alpine AJAX -->
                            <button x-data="{
                                loading: false,
                                editItem() {
                                    this.loading = true;
                                    axios.post('admin/website/stories/edit?id={{ $story->id }}')
                                        .then((res) => {
                                            //remove class loading from the button
                                            $('#content').html(res.data.view)
                                            this.loading = false;
                                        }).catch(() => {

                                        })
                                }
                            }" @click="editItem"
                                :class="{ 'opacity-50 pointer-events-none': loading }"
                                class="inline-block bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-xs transition">
                                <span x-show="!loading">Edit</span>
                                <span x-show="loading" class="inline-block animate-pulse">Loading...</span>
                            </button>

                            <!-- Delete Button with Alpine -->
                            <button x-data="{
                                loading: false,
                                deleteItem() {
                                    if (confirm('Are you sure you want to delete this story?')) {
                                        this.loading = true;
                                        axios.post('admin/website/stories/delete?id={{ $story->id }}').then(response => {
                                            document.querySelectorAll('.all-stories').forEach(button => {
                                                button.click();
                                            });
                                        });
                                    }
                                }
                            }" @click="deleteItem"
                                :class="{ 'opacity-50 pointer-events-none': loading }"
                                class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700 transition">
                                <span x-show="!loading">Delete</span>
                                <span x-show="loading" class="inline-block animate-pulse">Deleting...</span>
                            </button>
                        </td>
                    </tr>
                @endforeach

                @if ($stories->isEmpty())
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-400">No storys found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
