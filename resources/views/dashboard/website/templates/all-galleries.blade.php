<div class="w-full  mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg" x-data="galleryManager()">
    <h2 class="ui header">Gallery Management</h2>

    <template x-if="gallery.length === 0">
        <div class="ui message warning">
            No gallery images found.
        </div>
    </template>

    <div class="ui relaxed divided list" x-show="gallery.length > 0">
        <template x-for="(item, index) in gallery" :key="item.filename">
            <div class="item">
                <img class="ui small image" :src="item.url" alt="Image preview" style="object-fit: cover; height: 120px;">
                <div class="content">
                    <div class="header" x-text="item.caption || 'No caption provided'"></div>
                    <div class="description">
                        <p x-text="'Uploaded: ' + item.uploaded_at"></p>
                        <button @click="deleteImage(item.id, index)" class="ui red mini button mt-2">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="flex justify-center mt-6 space-x-2" x-show="galleries.last_page > 1">
    <button
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
        :disabled="galleries.current_page === 1"
        @click="loadPage(galleries.current_page - 1)">
        Prev
    </button>

    <template x-for="page in galleries.last_page" :key="page">
        <button
            class="px-3 py-1 rounded"
            :class="{'bg-blue-500 text-white': page === galleries.current_page, 'bg-gray-200 hover:bg-gray-300': page !== galleries.current_page}"
            @click="loadPage(page)"
            x-text="page">
        </button>
    </template>

    <button
        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
        :disabled="galleries.current_page === galleries.last_page"
        @click="loadPage(galleries.current_page + 1)">
        Next
    </button>
</div>

</div>


<script>
function galleryManager() {
    return {
        galleries: @json($galleries),
        gallery: [],

        init() {
            this.gallery =  this.galleries.data
        },

        loadPage(page) {
            axios.post(`/admin/website/galleries/list?page=${page}`)
                .then(response => {
                    this.gallery = response.data.galleries;
                    this.galleries.current_page = response.data.current_page
                })
                .catch(error => {

                });
        },

        deleteImage(filename, index) {
            if (!confirm('Are you sure you want to delete this image?')) return;

            axios.post('admin/website/galleries/delete?id=' + filename, {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            }).then(response => {
                if (response.data.success) {
                    this.gallery.splice(index, 1);
                } else {
                    alert('Failed to delete image');
                }
            }).catch(error => {
                console.error('Delete error:', error);
                alert('An error occurred.');
            });
        },
    }
}
</script>
