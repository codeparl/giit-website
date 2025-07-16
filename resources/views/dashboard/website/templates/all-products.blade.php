<!-- Products List Table -->
<div class="overflow-x-auto" x-data="manageProducts()">
    <table class="min-w-full ui table compact celled bg-white border border-gray-200 rounded-lg shadow">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="py-3 px-4 text-left">Image</th>
                <th class="py-3 px-4 text-left">Title</th>
                <th class="py-3 px-4 text-left">Category</th>
                <th class="py-3 px-4 text-left">Featured</th>
                <th class="py-3 px-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="border-t">
                    <td class="py-2 px-4 w-[10%]">
                        <img width="80" class="ui image   small rounded-md object-cover"
                             src="{{$product->image }}" alt="{{ $product->title }}">
                    </td>
                    <td class="py-2 px-4 font-semibold">{{ $product->title }}</td>
                    <td class="py-2 px-4">{{ $product->category }}</td>
                    <td class="py-2 px-4">
                        <span class="text-sm px-2 py-1 rounded-full {{ $product->is_featured ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->is_featured ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td class="py-2 px-4 space-x-2">
                        <button @click="editProduct($event.target)" data-id="{{ $product->id }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                            Edit
                        </button>
                        <button @click="deleteProduct($event.target)" data-id="{{ $product->id }}"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function manageProducts() {
        return {
            deleteProduct(button) {
                if (confirm('Are you sure you want to delete this product?')) {
                    button.classList.add('loading');

                    axios.post('admin/website/products/delete?id=' + button.dataset.id)
                        .then(() => {
                            button.classList.remove('loading');
                            document.querySelectorAll('.all-products').forEach(btn => btn.click());
                        })
                        .catch(() => {
                            button.classList.remove('loading');
                        });
                }
            },
            editProduct(button) {
                axios.post('admin/website/products/edit?id=' + button.dataset.id)
                    .then((res) => {
                      $('#content').html(res.data.view)
                    });
            }
        };
    }
</script>
