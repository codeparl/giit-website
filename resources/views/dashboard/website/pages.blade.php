<x-admin-page-layout>
    <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="allPages()" class="ui button load"> <i class="icon list"></i> All Pages</button>
                <button onclick="createPage()" class="ui all-pages button"> <i class="icon plus"></i>Create Page</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


        <script>
            function createPage(){
               axios.post('admin/website/pages/new').then((res)=>{
                    $('#content').html(res.data.view)
               })
            }
             function allPages(){
               axios.post('admin/website/pages/all-pages').then((res)=>{
                    $('#content').html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
    </div>
</x-admin-page-layout>
