<div>
    <table class="ui celled compact table">
        <thead>
            <tr>
                <th>Title</th>
                <th>name</th>
                <th>url</th>
                <th>url</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->name }}</td>
                    <td>{{ $page->url }}</td>
                    <td> <button onclick="editPage(this)" data-id="{{ $page->id }}" class="ui button icon blue small ">
                            <i class="icon edit"></i> </button>
                        <button onclick="deleteEvent(this)" data-id="{{ $page->id }}"
                            class="ui negative basic !rounded-md !ml-2 button"><i class="trash icon"></i></button>

                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
</div>
<script>
    function editPage(button) {
        //use axios to get page edit view
        const pageId = button.getAttribute('data-id');
        axios.get(`admin/ajax/website/pages/edit?id=${pageId}`)
            .then(res => {
                $('#content').html(res.data.view)
            })
            .catch(error => {
                console.error('Error fetching page edit view:', error);
            });
    }

    function deleteEvent(button) {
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

            axios.post('admin/website/pages/delete?id=' + button.dataset.id)
                .then((res) => {
                    //remove class loading from the button
                    button.classList.remove('loading');
                    document.querySelectorAll('.all-pages').forEach(button => {
                        button.click();
                    });


                }).catch(() => {})
        }
    }
</script>
