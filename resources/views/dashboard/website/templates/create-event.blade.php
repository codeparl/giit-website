@isset($eventItem)
 @php
    $data  = loadJson('forms/event');
    $data['title']  = 'Edit Event' ;

    @endphp
<div x-data="eventData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
    <x-form :data="$data" :css="['title' => 'text-giit', 'label' => '']">
    @slot('button')
          <button class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
           Update
        </button>
    @endslot
    </x-form>

</div>
<script>

    function eventData() {
        return {
            form: @json($eventItem),
             init(){
                document.getElementById('image-thumbnail')
                .src = '{{ asset("/") }}'+this.form.image

                this.form.start = new Date(this.form.start).toISOString().split('T')[0];
               if(this.form.end)
                this.form.end = new Date(this.form.end).toISOString().split('T')[0];
            },
            submit() {
                let data = new FormData()

                delete this.form.image
                for (const k in this.form)
                    data.append(k, this.form[k])


                if(this.$refs.image.files[0])
                data.append('image', this.$refs.image.files[0])

              const button  =   document.querySelector('.create-event')
                button.classList.add('loading');
                axios.post('admin/website/events/submit?id='+this.form.id, data, data)
                    .then((res) => {
                      button.classList.remove('loading');
                    }).catch(() => {

                    })
            }
        }

    }
</script>

@else
<div x-data="eventData()" class="w-full ui segment raised  lg:w-[75%] !mx-auto !my-4">
    <x-form :data="loadJson('forms/event')" :css="['title' => 'text-giit', 'label' => '']">
    @slot('button')
          <button class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2 ">
           Create
        </button>
    @endslot
    </x-form>

</div>
<script>

    function eventData() {
        return {
            form: {},
            submit() {
                let data = new FormData()

                for (const k in this.form)
                    data.append(k, this.form[k])


                if(this.$refs.image.files[0])
                data.append('image', this.$refs.image.files[0])

              const button  =   document.querySelector('.create-event')
                button.classList.add('loading');
                axios.post('admin/website/events/submit', data)
                    .then((res) => {
                      button.classList.remove('loading');
                    }).catch(() => {

                    })
            }
        }

    }
</script>
@endisset
