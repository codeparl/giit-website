<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="Posts()" class="ui button all-Posts load"> <i class="icon list"></i> All Posts</button>
                <button  onclick="_create()" class="ui create-Posts button"> <i class="icon plus"></i>Add Post</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function Posts(){
               axios.post('admin/website/Posts/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _create(){
               axios.post('admin/website/Posts/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
