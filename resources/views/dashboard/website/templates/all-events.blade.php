<!-- Events List Table -->
<div class="overflow-x-auto" x-data="manageEvent()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Event title</th>
                <th class="py-3 px-4 text-left">Date</th>
                <th class="py-3 px-4 text-left">Location</th>
                <th class="py-3 px-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $event)
                <tr class="border-t">
                    <td class="py-2 px-4">{{ $event->title }}</td>
                    <td class="py-2 px-4">{{ $event->start->format('Y-d-m') }} {!! $event->end ? '&mdash; ' . $event->end->format('Y-d-m') : '' !!} </td>
                    <td class="py-2 px-4">{{ $event->location }}</td>
                    <td class="py-2 px-4 space-x-2">
                        <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">View</button>
                        <button @click="editEvent($event.target)" data-id="{{ $event->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">Edit</button>
                        <button @click="deleteEvent($event.target)" data-id="{{ $event->id }}"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                    </td>
                </tr>
            @endforeach

            <!-- Add more rows as needed -->
        </tbody>
    </table>
</div>
<script>
    function manageEvent() {
        return {

            deleteEvent(button) {
                if (confirm('Are you sure you want to delete this event?')) {
                    //add class loading to the button
                    button = button || event.target;
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }
                    //send request to delete the event
                    //add class loading to the button
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }

                    axios.post('admin/website/events/delete?id=' + button.dataset.id)
                        .then((res) => {
                            //remove class loading from the button
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-event').forEach(button => {
                                button.click();
                            });


                        }).catch(() => {})
                }
            },
                editEvent(button) {

                axios.post('admin/website/events/edit?id=' + button.dataset.id)
                    .then((res) => {
                        //remove class loading from the button
                      $('#content').html(res.data.view)
                    }).catch(() => {})
            }
        }
    }
</script>
