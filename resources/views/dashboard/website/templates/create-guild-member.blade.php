@php
    $data = loadJson('forms/guild');
    $posts = __('school.guild');
    $data['title'] = isset($guildMember) ? 'Edit Guild Member' : 'Add Guild Member';
    $options = ['position' => array_keys($posts)];

@endphp

<div x-data="GuildMemberForm()" class="w-full ui segment raised lg:w-[75%] !mx-auto !my-4">
    <x-form :data="$data" :options="$options" :css="['title' => 'text-giit', 'label' => '']">
        @slot('button')
            <button
                class="ui button positive create-event transition-all ease-in-out duration-500 uppercase hover:bg-orange-600 rounded-lg p-2">
                {{ isset($guildMember) ? 'Update' : 'Save' }}
            </button>
        @endslot
    </x-form>
</div>

<script>
    function GuildMemberForm() {
        return {
            positions: @json($posts),
            form: @json($guildMember ?? []),
            init() {
                if (this.form.image) {
                    const thumbnail = document.getElementById('image-thumbnail');
                    if (thumbnail)
                        thumbnail.src = '{{ asset('/') }}' + this.form.image;
                }
                this.form.is_active = this.form.is_active == 1 ? true : false

                let vm = this
                $('[name="position"]').on('change', function() {
                    vm.form.bio = vm.positions[$(this).val()]
                })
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

                axios.post('admin/website/guild-members/submit' + (this.form.id ? '?id=' + this.form.id : ''), data)
                    .then(res => {
                        button.classList.remove('loading');
                        // handle success e.g., notify or reload
                    })
                    .catch(() => {
                        button.classList.remove('loading');
                        // handle error
                    });
            }
        }
    }
</script>
