<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="departments()" class="ui button all-departments load"> <i class="icon list"></i> All Departments</button>
                <button  onclick="_createAlumni()" class="ui create-departments button"> <i class="icon plus"></i>Add Department</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function departments(){
               axios.post('admin/website/departments/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createAlumni(){
               axios.post('admin/website/departments/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
