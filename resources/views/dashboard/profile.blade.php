@extends('layouts.admin-page',['showHeader'=>false])
@section('page-content')

    <div  class="my-0  bg-white relative p-0  z-[2]">
        <x-form.simple-form id="profileApp" class="profile-form justify-start  !px-0 !my-0 !w-full !lg:w-full">
            <div class="w-full  lg:w-[50%] ml-0  p-5">
                <x-form.field-group class="items-center" >
                <div class=" w-full lg:w-[45%]  p-0">
                    <x-form.file :src="auth()->user()->avatar" wrapper-class="!p-0 !border-0" thumb-class="!w-[100px] !h-[100px]"
                        :thumbnail="true" :fullimage="false"  name="avatar"
                        label="Profile Photo" ref="avatar" />
                </div>
                <div class=" w-full lg:w-[45%]">
                    <x-form.input label="Email Address" name="Email" type="email"
                        v-model="user.email" />
                </div>
            </x-form.field-group>
                <x-form.field-group>
                <div class=" w-full lg:w-[45%]">
                    <x-form.input label="First name" name="firstName" type="text"
                        v-model="profile.firstName" />
                </div>

                <div class=" w-full lg:w-[45%]">
                    <x-form.input label="Last Name" name="lastName" type="text"
                        v-model="profile.lastName" />
                </div>


            </x-form.field-group>

            <x-form.field-group>
                <div class=" w-full lg:w-[45%]">
                    <x-form.tag-input :assets="true" model="user" label="Contact" name="contacts" type="text"
                        v-model="user.contacts" />
                </div>

                <div class=" w-full lg:w-[45%]">
                    <x-form.tag-input model="user"  label="Social Media Account" name="socialNetworks" type="text"
                        v-model="user.socialNetworks" />
                </div>


            </x-form.field-group>
            <x-form.field-group>
                <div class=" w-full ">
                    <x-form.textarea label="Bio info" name="bio" type="text"
                        v-model="profile.bio" />
                </div>
            </x-form.field-group>
            <button class="ui marks-save-btn  button icon blue "
            @click.prevent="saveProfile">Update</button>
        </div>

        </x-form.simple-form>
    </div>

    <script>

Vue.createApp({

    data() {
        return {
            path: '/update-profile',
            profile: @json(auth()->user()->profile),
            user:{
                email:@js(auth()->user()->email),
                contacts:null,
                socialNetworks:null

            },
            avatar:null
        }
    },
    mounted() {
        this.user.contacts = this.profile.contacts
        this.user.socialNetworks = this.profile.socialNetworks
        thisApp.taggable(['contacts','socialNetworks'], this.user);
    },
    methods: {
        saveProfile(){
            this.profile = _.extend(this.profile, this.user)
            if ($('form.profile-form').find('input , select , textarea').valid() == false)
                        return;

            let data  = thisApp.formData(this.profile)
            if(this.$refs.avatar.files.length > 0)
            data.append('avatar',this.$refs.avatar.files[0])
            axios.post(this.path,data)

        }
    },

}).mount('#profileApp')

    </script>

@stop

