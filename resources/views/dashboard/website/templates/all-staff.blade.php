<!-- staffs List Table -->
<div class="overflow-x-auto" x-data="managestaff()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Photo</th>
                <th class="py-3 px-4 text-left">Name</th>
                <th class="py-3 px-4 text-left">Hire Date</th>
                <th class="py-3 px-4 text-left">email</th>
                <th class="py-3 px-4 text-left">phone</th>
                <th class="py-3 px-4 text-left">Status</th>
                <th class="py-3 px-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($staffs as $staff)
                <tr class="border-t">
                       <td class="py-2 px-4 !w-[10%]">
                        <img width="90" class="ui image circular avatar mini  rounded-full" src="{{ $staff->photo }}" >
                     </td>
                    <td class="py-2 px-4">{{ $staff->fullname }}</td>
                    <td class="py-2 px-4">{{ $staff->hire_date->format('Y-d-m')  }}  </td>
                    <td class="py-2 px-4">{{ $staff->email }}</td>
                    <td class="py-2 px-4">{{ $staff->phone }}</td>
                    <td class="py-2 px-4">{{ $staff->status }}</td>
                    <td class="py-2 px-4 space-x-2">
                        <button @click="editstaff($event.target)" data-id="{{ $staff->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">Edit</button>
                        <button @click="deletestaff($event.target)" data-id="{{ $staff->id }}"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Delete</button>
                    </td>
                </tr>
            @endforeach

            <!-- Add more rows as needed -->
        </tbody>
    </table>
</div>
<script>
    function managestaff() {
        return {

            deletestaff(button) {
                if (confirm('Are you sure you want to delete this staff?')) {
                    //add class loading to the button
                    button = button || staff.target;
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }
                    //send request to delete the staff
                    //add class loading to the button
                    if (!button.classList.contains('loading')) {
                        button.classList.add('loading');
                    }

                    axios.post('admin/website/staff/delete?id=' + button.dataset.id)
                        .then((res) => {
                            //remove class loading from the button
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-staff').forEach(button => {
                                button.click();
                            });


                        }).catch(() => {})
                }
            },
                editstaff(button) {

                axios.post('admin/website/staff/edit?id=' + button.dataset.id)
                    .then((res) => {
                        //remove class loading from the button
                      $('#content').html(res.data.view)
                    }).catch(() => {})
            }
        }
    }
</script>
