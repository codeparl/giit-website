<!-- Facilities List Table -->
<div class="overflow-x-auto" x-data="manageFacilities()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Image</th>
                <th class="py-3 px-4 text-left">Facility Name</th>
                <th class="py-3 px-4 text-left">Description</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Position</th>
                <th class="py-3 px-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($facilities as $facility)
                <tr class="border-t">
                    <td class="py-2 px-4 w-[10%]">
                        <img width="90" class="ui image rounded-lg" src="{{  $facility->image }}"
                            alt="Facility Image">
                    </td>
                    <td class="py-2 px-4 font-semibold">{{ $facility->title }}</td>
                    <td class="py-2 px-4 text-sm max-w-sm truncate">
                        {{ \Illuminate\Support\Str::limit(strip_tags($facility->description), 100) }}</td>
                    <td class="py-2 px-4">
                        <span
                            class="inline-block px-2 py-1 rounded text-xs font-medium {{ $facility->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $facility->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="py-2 px-4 text-center">{{ $facility->position }}</td>
                    <td class="py-2 px-4 space-x-2">
                        <button @click="editFacility($event.target)" data-id="{{ $facility->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">Edit</button>
                        <button @click="deleteFacility($event.target)" data-id="{{ $facility->id }}"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function manageFacilities() {
        return {
            deleteFacility(button) {
                if (confirm('Are you sure you want to delete this facility?')) {
                    button.classList.add('loading');

                    axios.post('admin/website/facilities/delete?id=' + button.dataset.id)
                        .then((res) => {
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-facilities').forEach(btn => btn.click());
                        })
                        .catch(() => {
                            button.classList.remove('loading');
                        });
                }
            },
            editFacility(button) {
                axios.post('admin/website/facilities/edit?id=' + button.dataset.id)
                    .then((res) => {
                        $('#content').html(res.data.view)
                    })
                    .catch(() => {});
            }
        }
    }
</script>
