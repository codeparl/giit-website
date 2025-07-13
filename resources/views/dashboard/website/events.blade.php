<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="events()" class="ui button all-event load"> <i class="icon list"></i> Events</button>
                <button  onclick="_createEvent()" class="ui create-event button"> <i class="icon plus"></i>Create Event</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function events(){
               axios.post('admin/website/events/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createEvent(){
               axios.post('admin/website/events/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

</x-admin-page-layout>
