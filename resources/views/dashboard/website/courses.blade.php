<x-admin-page-layout>
  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="course()" class="ui button all-course load"> <i class="icon list"></i> All Course</button>
                <button  onclick="_createCourse()" class="ui create-course button"> <i class="icon plus"></i>Add Course</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function course(){
               axios.post('admin/website/courses/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createCourse(){
               axios.post('admin/website/courses/create').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>
</x-admin-page-layout>
