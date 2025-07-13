@php
  $data = loadJson('forms/story');
     $data['title'] = 'Create Story/Testimonial';
@endphp
@isset($story)
@php
    $data['title'] = 'Edit story';
@endphp
    <div x-data="storyData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data"   :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Update
                </button>
            @endslot
        </x-form>
    </div>
    <script>
        function storyData() {
            return {
                form: @json($story),
                init() {
                    document.getElementById('image-thumbnail')
                        .src = '{{ asset('/') }}' + this.form.image

                        this.form.is_featured =  this.form.is_featured == 1 ? true : false

                },
                submit() {
                    let data = new FormData()

                    delete this.form.image
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/stories/submit?id=' + this.form.id, data, data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@else
    <div x-data="storyData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form  :data="$data"   :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Post Story
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function storyData() {
            return {
                form: {},
                submit() {
                    let data = new FormData()

                    for (const k in this.form)
                        data.append(k, this.form[k])
                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/story/submit', data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@endisset
