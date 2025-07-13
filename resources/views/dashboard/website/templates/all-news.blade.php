<!-- news List Table -->
<div class="overflow-x-auto" x-data="manageNews()">
    <div class="ui list !p-3">
        @foreach ($newsItems as $item)
            <div class="item border-b-2 !py-2">
                <img class="ui tiny !rounded-lg image" src="{{ asset($item->image) }}">
                <div class="content">
                    <a class="header" href="#">{{ $item->title }}</a>
                    <div class="description">{!! truncate($item->summary, 70) !!}</b></a> just now.</div>
                    <div class="ui icon buttons mini  !float-right">
                        <button @click="editNews($event.target)" data-id="{{ $item->id }}" class="ui blue basic !rounded-md button"><i data-id="{{ $item->id }}" class="edit icon"></i></button>
                        <button @click="deleteEvent($event.target)" data-id="{{ $item->id }}"
                            class="ui negative basic !rounded-md !ml-2 button"><i data-id="{{ $item->id }}" class="trash icon"></i></button>

                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>
<script>
    function manageNews() {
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

                    axios.post('admin/website/news/delete?id=' + button.dataset.id)
                        .then((res) => {
                            //remove class loading from the button
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-event').forEach(button => {
                                button.click();
                            });


                        }).catch(() => {})
                }
            },
            editNews(button) {

                axios.post('admin/website/news/edit?id=' + button.dataset.id)
                    .then((res) => {
                        //remove class loading from the button
                      $('#content').html(res.data.view)
                    }).catch(() => {})
            }
        }
    }
</script>
