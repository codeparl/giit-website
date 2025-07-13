    @php
        $data = loadJson('page');
    @endphp

    <section x-data="pageData()" class="  px-7 py-3 my-5 lg:w-[75%] mx-auto shadow-lg rounded-lg w-full">
        <x-form :css="['title' => 'heading text-2xl', 'label' => 'text-giit text-xl']" :data="$data">

            @slot('button')
                <button
                    class="bg-gray-600  text-white transition-all ease-in-out duration-500 uppercase hover:bg-gray-600 rounded-full p-2 ">Create</button>
            @endslot

        </x-form>

    </section>
    <script>
        function pageData() {
            return {
                form: {},
                submit() {
                    axios.post('admin/website/pages/create',this.form)
                    .then((res)=>{
                        console.log('page submited')
                    }).catch(()=>{

                    })
                }
            }

        }
    </script>
