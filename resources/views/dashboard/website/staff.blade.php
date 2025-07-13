<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="staff()" class="ui button all-staff load"> <i class="icon list"></i> All staff</button>
                <button  onclick="_create()" class="ui create-staff button"> <i class="icon plus"></i>Add Post</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function staff(){
               axios.post('admin/website/staff/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _create(){
               axios.post('admin/website/staff/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
