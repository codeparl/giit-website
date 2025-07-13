<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="news()" class="ui button all-event load"> <i class="icon list"></i> news</button>
                <button  onclick="_createEvent()" class="ui create-event button"> <i class="icon plus"></i>Create Event</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function news(){
               axios.post('admin/website/news/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createEvent(){
               axios.post('admin/website/news/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

</x-admin-page-layout>

