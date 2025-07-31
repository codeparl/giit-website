@php
    $data = loadJson('forms/slide');
    $data['title'] = isset($slide) ? 'Edit slide' : 'Add slide';
@endphp

<div x-data="slideForm()" class="w-full ui segment raised lg:w-[75%] !mx-auto !my-4">
    <x-form :data="$data"   :css="['title' => 'text-giit', 'label' => '']">
        @slot('button')
            <button
                class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2">
                {{ isset($slide) ? 'Update' : 'Save' }}
            </button>
        @endslot
    </x-form>
</div>

<script>
    function slideForm() {
        return {
            form: @json($slide ?? []),
            init() {
                console.log(this.form)
                if (this.form.image) {
                    const thumbnail = document.getElementById('image-thumbnail');
                    if (thumbnail)
                        thumbnail.src = '{{ asset('/') }}' + this.form.image;
                }


                this.form.active = this.form.active == 1 ? true : false;



            },
            submit() {
                const data = new FormData();
                delete this.form.image;

                for (const key in this.form)
                    data.append(key, this.form[key]);

                if (this.$refs.image?.files[0])
                    data.append('image', this.$refs.image.files[0]);

                const button = document.querySelector('.create-event');
                button.classList.add('loading');

                axios.post('admin/website/home-slides/submit' + (this.form.id ? '?id=' + this.form.id : ''), data)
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
