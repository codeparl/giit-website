<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="facilities()" class="ui button all-facilities load"> <i class="icon list"></i> Facilities</button>
                <button  onclick="_createfacility()" class="ui create-event button"> <i class="icon plus"></i>Add facility</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function facilities(){
               axios.post('admin/website/facilities/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createfacility(){
               axios.post('admin/website/facilities/create').then((res)=>{
                    $('#content').empty().html(res.data.view)

               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

</x-admin-page-layout>
