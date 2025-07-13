<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="galleries()" class="ui button all-event load"> <i class="icon list"></i> Galleries</button>
                <button  onclick="_creategallery()" class="ui create-event button"> <i class="icon plus"></i>Add Gallery</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function galleries(){
               axios.post('admin/website/galleries/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _creategallery(){
               axios.post('admin/website/galleries/add').then((res)=>{
                    $('#content').empty().html(res.data.view)

               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

@vite(['resources/js/gallery-uploader.js'])
</x-admin-page-layout>
