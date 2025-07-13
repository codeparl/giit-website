<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="stories()" class="ui button all-stories load"> <i class="icon list"></i> All stories</button>
                <button  onclick="_create()" class="ui create-stories button"> <i class="icon plus"></i>Add story</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function stories(){
               axios.post('admin/website/stories/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _create(){
               axios.post('admin/website/stories/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
