<!-- Guild Members List Table -->
<div class="overflow-x-auto" x-data="manageGuildMembers()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Photo</th>
                <th class="py-3 px-4 text-left">Name</th>
                <th class="py-3 px-4 text-left">Position</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($guildMembers as $member)
                <tr class="border-t">
                    <td class="py-2 px-4 w-[10%]">
                        <img width="80" class="ui image circular avatar mini rounded-full object-cover"
                             src="{{  $member->image }}" alt="{{ $member->name }}">
                    </td>
                    <td class="py-2 px-4 font-semibold">{{ $member->name }}</td>
                    <td class="py-2 px-4">{{ $member->position }}</td>
                    <td class="py-2 px-4">
                        <span class="text-sm px-2 py-1 rounded-full {{ $member->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $member->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="py-2 px-4 space-x-2">
                        <button @click="editMember($event.target)" data-id="{{ $member->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                            Edit
                        </button>
                        <button @click="deleteMember($event.target)" data-id="{{ $member->id }}"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function manageGuildMembers() {
        return {
            deleteMember(button) {
                if (confirm('Are you sure you want to delete this guild member?')) {
                    button.classList.add('loading');

                    axios.post('admin/website/guild-members/delete?id=' + button.dataset.id)
                        .then(() => {
                            button.classList.remove('loading');
                            // reload or refresh table
                            document.querySelectorAll('.all-guild-members').forEach(btn => btn.click());
                        })
                        .catch(() => {
                            button.classList.remove('loading');
                        });
                }
            },
            editMember(button) {
                axios.post('admin/website/guild-members/edit?id=' + button.dataset.id)
                    .then((res) => {
                        $('#content').html(res.data.view)
                    });
            }
        };
    }
</script>
