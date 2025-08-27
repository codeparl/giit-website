@php
    $data = loadJson('forms/application');
@endphp
@push('step-form')
    <link href="{{ asset('js/semantic/semantic.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('js/select2.min.css') }}" rel="stylesheet" type="text/css" />

    <script src="{{ asset('js/jquery.js') }}"></script>
    <link href="{{ asset('animate.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('js/smart_wizard_all.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --sw-border-color: #eeeeee;
            --sw-toolbar-btn-color: #ffffff;
            --sw-toolbar-btn-background-color: #8B4389;
            --sw-anchor-default-primary-color: #f8f9fa;
            --sw-anchor-default-secondary-color: #b0b0b1;
            --sw-anchor-active-primary-color: #8B4389;
            --sw-anchor-active-secondary-color: #ffffff;
            --sw-anchor-done-primary-color: #a0469d;
            --sw-anchor-done-secondary-color: #fefefe;
            --sw-anchor-disabled-primary-color: #f8f9fa;
            --sw-anchor-disabled-secondary-color: #dbe0e5;
            --sw-anchor-error-primary-color: #dc3545;
            --sw-anchor-error-secondary-color: #ffffff;
            --sw-anchor-warning-primary-color: #ffc107;
            --sw-anchor-warning-secondary-color: #ffffff;
            --sw-progress-color: #8B4389;
            --sw-progress-background-color: #e8d4e7;
            --sw-loader-color: #8B4389;
            --sw-loader-background-color: #f8f9fa;
            --sw-loader-background-wrapper-color: rgba(255, 255, 255, 0.7);
        }
    </style>
@endPush
<x-page page="application">

    @php
        $f_courses = loadJson('faculties_courses');
        $courses = \App\Models\Course::pluck('title')->toArray();
        foreach ($f_courses as $key => $list) {
            foreach ($list as $curseItem) {
                $courses = array_merge($courses, $curseItem);
            }
        }
        $options = ['first_choice' => $courses, 'second_choice' => $courses];
    @endphp

    <section id="formsection" x-data="applicationData()" class="w-full lg:!w-[80%] !mx-auto !py-5 !my-5 ui segment raised">
        <x-step-form :options="$options" :data="$data" id="application-step-form" :css="['title' => 'text-giit', 'label' => '']" />
        <div id="responseModal" class="ui modal">
            <div class="header"></div>
            <div class="content scrolling">
                <div class="ui success message" style="display:none;"></div>
                <div class="ui error message" style="display:none;">
                    <ul class="list  text-lg"></ul>
                </div>
            </div>
            <div class="actions">
                <div class="ui approve button">OK</div>
            </div>
        </div>



    </section>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="js/semantic/semantic.min.js"></script>

    <script>
        function applicationData() {
            return {
                form: {},
                submitted: false,
                init() {
                    $(function() {
                        $('.ui.checkbox.radio').checkbox()
                        $('select').each(function() {
                            $($(this)).select2()
                        })
                    });

                },
                submit() {
                    let data = new FormData()
const button = document.querySelector('.submit')
                        submitted = true;
                        $(button).addClass('disabled')
                    for (const k in this.form)
                        data.append(k, this.form[k])

                    if (this.$refs.passport_photo.files[0])
                        data.append('passport_photo', this.$refs.passport_photo.files[0])

                    if (this.$refs.id_proof.files[0])
                        data.append('id_proof', this.$refs.id_proof.files[0])

                    if (this.$refs.uce.files[0])
                        data.append('uce', this.$refs.uce.files[0])
                    if (this.$refs.uace.files[0])
                        data.append('uace', this.$refs.uace.files[0])

                    if (this.$refs.transcript.files[0])
                        data.append('transcript', this.$refs.transcript.files[0])


                    button.classList.add('loading');
                    axios.post('application', data)
                        .then((res) => {
                            this.submitted = true;
                            $(button).removeClass('disabled')
                            button.classList.remove('loading');
                            showResponseModal({
                                title: 'Application Submitted',
                                success: 'Your application was submitted successfully!'
                            });
                        }).catch((err) => {
                           this.submitted = false;
                         $(button).removeClass('disabled')
                            button.classList.remove('loading');
                            showResponseModal({
                                title: 'Form Submission Failed',
                                 errors: err.response.data.errors

                            });

                        })
                }
            }

        }


        function showResponseModal(data) {
            $('#responseModal')
                .modal({
                    onShow: function() {
                        const modal = $(this);

                        // Set the header
                        modal.find('.header').text(data.title || '');

                        // Reset content
                        modal.find('.success.message').hide();
                        modal.find('.error.message').hide();
                        modal.find('.error.message .list').empty();

                        // If success message
                        if (data.success) {
                            modal.find('.success.message')
                                .text(data.success)
                                .show();
                        }

                        // If error messages (array or object)
                        if (data.errors) {
                            const $list = modal.find('.error.message .list');

                            if (Array.isArray(data.errors)) {
                                data.errors.forEach(err => $list.append(`<li>${err}</li>`));
                            } else {
                                // If errors is an object {field: [messages]}
                                Object.values(data.errors).forEach(errArr => {
                                    errArr.forEach(err => $list.append(`<li>${err}</li>`));
                                });
                            }

                            modal.find('.error.message').show();
                        }
                    }
                })
                .modal('show');
        }
    </script>


</x-page>
