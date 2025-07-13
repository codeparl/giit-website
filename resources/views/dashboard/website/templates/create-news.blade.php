@isset($newsItem)
<div x-data="newsEditData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
    @php
    $data  = loadJson('forms/news');
    $data['title']  = 'Edit News Item' ;
    @endphp
    <x-form :data=" $data " :css="['title' => 'text-giit', 'label' => '']">
    @slot('button')
          <button class="ui button positive create-news transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
           Update
        </button>
    @endslot
    </x-form>
</div>
<script>
    function newsEditData() {
        return {
            form:@json($newsItem),
            init(){
                document.getElementById('image-thumbnail')
                .src = '{{ asset("/") }}'+this.form.image

                this.form.date = new Date(this.form.date).toISOString().split('T')[0];

          if(quill && this.form.content ){
            const value = this.form.content
            const delta = quill.clipboard.convert({html:value})
                quill.setContents(delta, 'silent')
          }

            },
            submit() {
                let data = new FormData()
                     if(quill)
                    this.form.content =  quill.getSemanticHTML()
                delete this.form.image
                for (const k in this.form)
                    data.append(k, this.form[k])


                if(this.$refs.image.files[0])
                data.append('image', this.$refs.image.files[0])


              const button  =   document.querySelector('.create-news')
                button.classList.add('loading');
                axios.post('admin/website/news/submit?=id'+this.form.id, data)
                    .then((res) => {
                      button.classList.remove('loading');
                    }).catch(() => {

                    })
            }
        }

    }
</script>

@else
<div x-data="newsData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
    <x-form :data="loadJson('forms/news')" :css="['title' => 'text-giit', 'label' => '']">
    @slot('button')
          <button class="ui button positive create-news transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
           Create
        </button>
    @endslot
    </x-form>
</div>
<script>
    function newsData() {
        return {
            form: {},
            init(){


            },
            submit() {
                let data = new FormData()
                     if(quill)
                    this.form.content =  quill.getSemanticHTML()

                for (const k in this.form)
                    data.append(k, this.form[k])


                if(this.$refs.image.files[0])
                data.append('image', this.$refs.image.files[0])

              const button  =   document.querySelector('.create-news')
                button.classList.add('loading');
                axios.post('admin/website/news/submit', data)
                    .then((res) => {
                      button.classList.remove('loading');
                    }).catch(() => {

                    })
            }
        }

    }
</script>


@endisset

