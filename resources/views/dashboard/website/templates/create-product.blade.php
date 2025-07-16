@php
    $data = loadJson('forms/product');
    $data['title'] = isset($product) ? 'Edit Product' : 'Add Product';
    $options = ['course' => App\Models\Course::pluck('title')->toArray()];
@endphp

<div x-data="ProductForm()" class="w-full ui segment raised lg:w-[75%] !mx-auto !my-4">
    <x-form :data="$data" :options="$options"  :css="['title' => 'text-giit', 'label' => '']">
        @slot('button')
            <button
                class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2">
                {{ isset($product) ? 'Update' : 'Save' }}
            </button>
        @endslot
    </x-form>
</div>

<script>
    function ProductForm() {
        return {
            form: @json($product ?? []),
            init() {
                if (this.form.image) {
                    const thumbnail = document.getElementById('image-thumbnail');
                    if (thumbnail)
                        thumbnail.src = '{{ asset('/') }}' + this.form.image;
                }
                 if (quill && this.form.content) {
                        const value = this.form.content
                        const delta = quill.clipboard.convert({
                            html: value
                        })
                        quill.setContents(delta, 'silent')
                    }

                this.form.is_featured = this.form.is_featured == 1 ? true : false;



            },
            submit() {
                const data = new FormData();
                delete this.form.image;
                      if (quill)
                        this.form.content = quill.getSemanticHTML()

                for (const key in this.form)
                    data.append(key, this.form[key]);

                if (this.$refs.image?.files[0])
                    data.append('image', this.$refs.image.files[0]);

                const button = document.querySelector('.create-event');
                button.classList.add('loading');

                axios.post('admin/website/products/submit' + (this.form.id ? '?id=' + this.form.id : ''), data)
                    .then(res => {
                        button.classList.remove('loading');
                        // Show success toast, close modal or reload
                    })
                    .catch(() => {
                        button.classList.remove('loading');
                        // Show error feedback
                    });
            }
        }
    }
</script>
