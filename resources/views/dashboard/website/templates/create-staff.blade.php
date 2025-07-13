@php
  $data = loadJson('forms/staff');
     $data['title'] = 'Create Staff';
     $options = ['position'=>__('school.positions'),'department_id'=>App\Models\Department::pluck('id','name')->toArray()];

@endphp
@isset($staff)
@php
    $data['title'] = 'Edit staff';
@endphp
    <div x-data="staffData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data" :options="$options"  :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Update
                </button>
            @endslot
        </x-form>
    </div>
    <script>
        function staffData() {
            return {
                form: @json($staff),
                init() {
                    document.getElementById('photo-thumbnail')
                        .src = '{{ asset('/') }}' + this.form.photo
            this.form.hire_date = new Date(this.form.hire_date).toISOString().split('T')[0];

                },
                submit() {
                    let data = new FormData()

                    delete this.form.photo
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.photo.files[0])
                        data.append('photo', this.$refs.photo.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/staff/submit?id=' + this.form.id, data, data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@else
    <div x-data="staffData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form  :data="$data" :options="$options"  :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Post Staff
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function staffData() {
            return {
                form: {},
                submit() {
                    let data = new FormData()

                    for (const k in this.form)
                        data.append(k, this.form[k])
                    if (this.$refs.photo.files[0])
                        data.append('photo', this.$refs.photo.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/staff/submit', data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@endisset
