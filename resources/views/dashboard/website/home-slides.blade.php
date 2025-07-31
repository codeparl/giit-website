<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="slides()" class="ui button all-slides load"> <i class="icon list"></i> All slides</button>
                <button  onclick="_createSlide()" class="ui create-slides button"> <i class="icon plus"></i>Add Slide</button>

            </div>
        </div>
        
        <div id="content" class="w-full"> </div>


          <script>
            function slides(){
               axios.post('admin/website/home-slides/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createSlide(){
               axios.post('admin/website/home-slides/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
