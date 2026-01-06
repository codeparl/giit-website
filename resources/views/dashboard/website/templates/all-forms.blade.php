<div class="bg-white" x-data="applications()">

    <!-- Toast -->
    <div id="toast"
         class="fixed top-5 right-5 hidden px-4 py-2 rounded shadow text-white text-sm z-50">
    </div>

    <div class="mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold">Applications</h1>
        </div>

        <!-- Applications Table -->
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">#</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Photo</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Name</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Gender</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Program</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Email</th>
                    <th class="px-4 py-2 text-left text-base font-semibold text-gray-600">Phone</th>
                    <th class="px-4 py-2 text-base font-semibold text-gray-600">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($applications as $index => $app)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-base text-gray-800">{{ $index + 1 }}</td>
                        <td class="py-2 px-4 !w-[10%]">
                            <img width="100" class="ui image mini" src="{{ $app->passport_photo }}">
                        </td>
                        <td class="px-4 py-2 text-base text-gray-800">
                            {{ $app->surname }} {{ $app->given_name }}
                        </td>
                        <td class="px-4 py-2 text-base text-gray-800">{{ $app->gender }}</td>
                        <td class="px-4 py-2 text-base text-gray-800">{{ $app->study_program }}</td>
                        <td class="px-4 py-2 text-base text-gray-800">{{ $app->email ?? '-' }}</td>
                        <td class="px-4 py-2 text-base text-gray-800">{{ $app->phone }}</td>
                        <td class="px-4 py-2 text-base text-gray-800 flex space-x-2">

                            <!-- View -->
                            <button data-id="{{ $app->id }}"
                                    @click.prevent="viewForm($event.target)"
                                    class="bg-green-500 ui button green mini hover:bg-green-600 text-white px-3 py-1 rounded text-xs">
                                View
                            </button>

                            <!-- Delete -->
                            <button data-id="{{ $app->id }}"
                                    @click.prevent="deleteEvent($event.target)"
                                    class="bg-red-500 ui button red mini hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                Delete
                            </button>

                            <!-- Send Mail -->
                            <button x-data="{ sending: false }"
                                    data-id="{{ $app->id }}"
                                    @click.prevent="sendMail($event.target)"
                                    class="bg-indigo-500 ui button transition blue mini hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs"
                                    :class="{ 'opacity-50 pointer-events-none': sending }">
                                <span data-id="{{ $app->id }}" x-show="!sending">Send Mail</span>
                                <span data-id="{{ $app->id }}" x-show="sending" class="animate-pulse">Sending...</span>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-gray-500 text-base">
                            No applications found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4" id="pagination-links" @click.prevent="loadPage($event)">
            {{ $applications->links() }}
        </div>
    </div>

    <!-- Alpine Component -->
    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');

            toast.textContent = message;
            toast.classList.remove('hidden');

            toast.className =
                'fixed top-5 right-5 px-4 py-2 rounded shadow text-white text-sm z-50 ' +
                (type === 'success' ? 'bg-green-600' : 'bg-red-600');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        function applications() {
            return {
                loading: false,

                loadPage(event) {
                    const link = event.target.closest('a');
                    if (!link) return;

                    this.loading = true;
                    axios.get(link.href)
                        .then(res => $('#content').html(res.data.view))
                        .catch(() => showToast('Failed to load page', 'error'))
                        .finally(() => this.loading = false);
                },

                viewForm(button) {
                    axios.post('admin/website/applications/view?id=' + button.dataset.id)
                        .then(res => $('#content').html(res.data.view))
                        .catch(() => showToast('Failed to load application', 'error'));
                },

                deleteEvent(button) {
                    if (!confirm('Are you sure you want to delete this application?')) return;

                    axios.post('admin/website/applications/delete', { id: button.dataset.id })
                        .then(() => {
                            showToast('Application deleted successfully');
                            document.querySelector('#pagination-links a')?.click();
                        })
                        .catch(() => showToast('Delete failed', 'error'));
                },

                sendMail(button) {
                    const id = button.dataset.id;
                    this.sending = true;

                    axios.post('admin/website/applications/send-mail', { id })
                        .then(res => {
                            showToast(res.data.message || 'Email sent successfully');
                        })
                        .catch(err => {
                            showToast(
                                err.response?.data?.message || 'Failed to send email',
                                'error'
                            );
                        })
                        .finally(() => this.sending = false);
                }
            }
        }
    </script>
</div>
