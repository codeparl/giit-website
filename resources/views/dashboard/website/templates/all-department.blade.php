<!-- Events List Table -->
<div class="overflow-x-auto" x-data="manageEvent()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Photo</th>
                <th class="py-3 px-4 !w-[25%] text-left">Name</th>
                <th class="py-3 px-4 text-left md:w-[10%]">Head </th>
                <th class="py-3 px-4 text-left md:w-[30%]">Description</th>
                <th class="py-3 px-4 md:w-[20%] text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($departments as $department)
                <tr class="border-t">
                    <td class="py-2 px-4 !w-[15%]">
                        <img width="150" class="ui image   tiny  " src="{{ $department->image }}" alt=""
                            srcset="">
                    </td>
                    <td class="py-2 px-4 !w-[25%]">{{ $department->name }}</td>
                    <td class="py-2 px-4">{{ $department->head }} </td>
                    <td class="py-2 px-4">{{ $department->description }}</td>
                    <td class="py-2 px-4 space-x-2 ">
                        <button @click="editEvent($event.target)" data-id="{{ $department->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">Edit</button>
                        <button @click="deleteEvent($event.target)" data-id="{{ $department->id }}"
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
                if (confirm('Are you sure you want to delete this alumnus?')) {
                    //add class loading to the button
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }
                    //send request to delete the alumnus
                    //add class loading to the button
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }

                    axios.post('admin/website/departments/delete?id=' + button.dataset.id)
                        .then((res) => {
                            //remove class loading from the button
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-alumnus').forEach(button => {
                                button.click();
                            });


                        }).catch(() => {})
                }
            },
            editEvent(button) {

                axios.post('admin/website/departments/edit?id=' + button.dataset.id)
                    .then((res) => {
                        //remove class loading from the button
                        $('#content').html(res.data.view)
                    }).catch(() => {})
            }
        }
    }
</script>
