@php
    $data = loadJson('forms/facility');
    $data['title'] = 'Create Facility';
@endphp

@isset($facility)
    @php
        $data['title'] = 'Edit Facility';
    @endphp

    <div x-data="FacilityData()" class="w-full ui segment raised lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2">
                    Update
                </button>
            @endslot
        </x-form>
    </div>

    <script>
        function FacilityData() {
            return {
                form: @json($facility),
                init() {
                    if (this.form.image) {
                        document.getElementById('image-thumbnail').src = '{{ asset('/') }}' + this.form.image;
                    }
                        this.form.is_active =  this.form.is_active == 1 ? true : false

                },
                submit() {
                    let data = new FormData();
                    delete this.form.image;
                    for (const key in this.form) {
                        data.append(key, this.form[key]);
                    }
                    if (this.$refs.image?.files?.[0]) {
                        data.append('image', this.$refs.image.files[0]);
                    }

                    const button = document.querySelector('.create-event');
                    button.classList.add('loading');

                    axios.post('admin/website/facilities/submit?id=' + this.form.id, data)
                        .then(res => {
                            button.classList.remove('loading');
                            // You can add a toast or reload logic here
                        }).catch(() => {
                            button.classList.remove('loading');
                        });
                }
            }
        }
    </script>
@else
    <div x-data="FacilityData()" class="w-full ui segment raised lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2">
                    Post
                </button>
            @endslot
        </x-form>
    </div>

    <script>
        function FacilityData() {
            return {
                form: {},
                submit() {
                    let data = new FormData();

                    if (typeof quill !== 'undefined') {
                        this.form.description = quill.getSemanticHTML();
                    }

                    for (const key in this.form) {
                        data.append(key, this.form[key]);
                    }

                    if (this.$refs.image?.files?.[0]) {
                        data.append('image', this.$refs.image.files[0]);
                    }

                    const button = document.querySelector('.create-event');
                    button.classList.add('loading');

                    axios.post('admin/website/facilities/submit', data)
                        .then(res => {
                            button.classList.remove('loading');
                            // Show success or refresh UI
                        }).catch(() => {
                            button.classList.remove('loading');
                        });
                }
            }
        }
    </script>
@endisset
