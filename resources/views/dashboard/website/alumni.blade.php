<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="alumni()" class="ui button all-alumni load"> <i class="icon list"></i> All Alumni</button>
                <button  onclick="_createAlumni()" class="ui create-alumni button"> <i class="icon plus"></i>Add Alumnus</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function alumni(){
               axios.post('admin/website/alumni/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createAlumni(){
               axios.post('admin/website/alumni/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
