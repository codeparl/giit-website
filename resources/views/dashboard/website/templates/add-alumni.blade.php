@isset($alumnus)
    @php
        $data = loadJson('forms/alumni');
        $data['title'] = 'Edit Alumni';
    @endphp
    <div x-data="alumnusData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Update
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function alumnusData() {
            return {
                form: @json($alumnus),
                init() {
                    document.getElementById('image-thumbnail')
                        .src = '{{ asset('/') }}' + this.form.image

                    this.form.year = new Date(this.form.year).toISOString().split('T')[0];

                    if (quill && this.form.story) {
                        const value = this.form.story
                        const delta = quill.clipboard.convert({
                            html: value
                        })
                        quill.setContents(delta, 'silent')
                    }
                },
                submit() {
                    let data = new FormData()

                    if (quill)
                        this.form.story = quill.getSemanticHTML()
                    delete this.form.image
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/alumni/submit?id=' + this.form.id, data, data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@else
    <div x-data="alumnusData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :data="loadJson('forms/alumni')" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Post
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function alumnusData() {
            return {
                form: {},
                submit() {
                    let data = new FormData()
                    if (quill)
                        this.form.story = quill.getSemanticHTML()
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/alumni/submit', data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@endisset
