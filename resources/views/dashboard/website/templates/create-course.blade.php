@php
  $data = loadJson('forms/course');
  $departments =  \App\Models\Department::pluck('id','name')->toArray();

  $options = ['department_id'=>$departments];

@endphp
@isset($course)
@php
    $data['title'] = 'Edit Course';
@endphp

    <div x-data="courseData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :data="$data" :options="$options" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Update
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function courseData() {
            return {
                form: @json($course),
                init() {
                    console.log(this.form)
                    document.getElementById('image-thumbnail')
                        .src = this.form.image

                    if (quill && this.form.content) {
                        const value = this.form.content
                        const delta = quill.clipboard.convert({
                            html: value
                        })
                        quill.setContents(delta, 'silent')
                    }
                                    this.form.is_active= this.form.is_active == 1 ? true : false;

                },
                submit() {
                    let data = new FormData()

                    if (quill)
                        this.form.content = quill.getSemanticHTML()
                    delete this.form.image
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/courses/submit?id=' + this.form.id, data, data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@else
    <div x-data="coursesData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
        <x-form :options="$options"  :data="$data" :css="['title' => 'text-giit', 'label' => '']">
            @slot('button')
                <button
                    class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
                    Post
                </button>
            @endslot
        </x-form>

    </div>
    <script>
        function coursesData() {
            return {
                form: {},
                submit() {
                    let data = new FormData()
                    if (quill)
                        this.form.content = quill.getSemanticHTML()
                    for (const k in this.form)
                        data.append(k, this.form[k])


                    if (this.$refs.image.files[0])
                        data.append('image', this.$refs.image.files[0])

                    const button = document.querySelector('.create-event')
                    button.classList.add('loading');
                    axios.post('admin/website/courses/submit', data)
                        .then((res) => {
                            button.classList.remove('loading');
                        }).catch(() => {

                        })
                }
            }

        }
    </script>
@endisset
