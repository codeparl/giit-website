<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="guildMembers()" class="ui button all-event load"> <i class="icon list"></i> Guild Members</button>
                <button  onclick="_createguild()" class="ui create-event button"> <i class="icon plus"></i>Add Member</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function guildMembers(){
               axios.post('admin/website/guild-members/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createguild(){
               axios.post('admin/website/guild-members/create').then((res)=>{
                    $('#content').empty().html(res.data.view)

               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

</x-admin-page-layout>
