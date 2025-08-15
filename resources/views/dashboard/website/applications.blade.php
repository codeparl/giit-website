<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="appForms()" class="ui button all-appForms load"> <i class="icon list"></i> All Forms</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function appForms(){
               axios.post('admin/website/applications/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }

            $(function(){
                $('.load').click()
            })
        </script>
  </div>



</x-admin-page-layout>
