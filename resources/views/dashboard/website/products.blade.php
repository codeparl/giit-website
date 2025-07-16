<x-admin-page-layout>

  <div class="bg-white">
        <div class="p-5 w-full bg-gray-200">
            <div class="ui buttons blue">
                <button  onclick="product()" class="ui button all-event load"> <i class="icon list"></i> Products</button>
                <button  onclick="_createproduct()" class="ui create-event button"> <i class="icon plus"></i>Add Product</button>

            </div>
        </div>
        <div id="content" class="w-full"> </div>


          <script>
            function product(){
               axios.post('admin/website/products/list').then((res)=>{
                    $('#content').empty().html(res.data.view)
               })
            }
             function _createproduct(){
               axios.post('admin/website/products/create').then((res)=>{
                    $('#content').empty().html(res.data.view)

               })
            }
            $(function(){
                $('.load').click()
            })
        </script>
  </div>

</x-admin-page-layout>
