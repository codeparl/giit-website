@props(['data', 'options' => [], 'id' => null, 'button' => null, 'css' => ['title' => 'text-white', 'label' => '']])

<header>
    <h2 class="heading {{ $css['title'] }} !py-5 text-3xl text-center">{{ $data['title'] }}</h2>
</header>
<div id="{{ $id ?? '' }}" class="flex flex-col space-y-4 ">

    <ul style="z-index: 0 !important" class="nav z-index-0 nav-progress">
        @foreach ($data['sections'] as $section)
            <li class="nav-item">
                <a class="nav-link" href="{{ route('application') . '#step-' . ($loop->index + 1) }}">
                    <div class="num">{{ $loop->index + 1 }}</div>
                    {{ $section['title'] }}
                </a>
            </li>
        @endforeach
         <li class="nav-item">
                <a class="nav-link" href="{{ route('application') . '#step-' . (count($data['sections']) + 1) }}">
                    <div class="num">{{ count($data['sections']) + 1 }}</div>
                     SUBMIT APPLICATION
                </a>
            </li>
    </ul>
    <div class="hidden wizardMessage bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
        role="alert">
    </div>
    <div class="tab-content">
        @foreach ($data['sections'] as $section)
            <div id="step-{{ $loop->index + 1 }}" class="tab-pane" role="tabpanel"
                aria-labelledby="step-{{ $loop->index + 1 }}">
                <form action="" id="app-form-{{ $loop->index + 1 }}" method="post" class=" w-full mx-auto   px-4">
                    <div class="p-7 my-6 bg-giit-100 border-b-4 border-giit-300 ">
                        <h3 class="heading text-2xl py-5">{{ $section['title'] }}</h3>
                        <p class="prose text-base">{{ $section['description'] }}</p>
                    </div>

                    <div class="w-full mx-auto">
                        @foreach ($section['fields'] as $field)
                            <x-control :data="$field" :options="$options" :css="['label' => $css['label']]" />
                        @endforeach
                    </div>
                </form>

            </div>
        @endforeach
        {{-- last step  --}}
        <div id="step-{{ count($data['sections']) + 1 }}" class="tab-pane" role="tabpanel"
            aria-labelledby="step-{{ count($data['sections']) + 1 }}">

                @include('partials.app-notes')
            <div class=" w-full flex justify-center items-center  p-5">
                <button  @click="submit($event.target)" type="button" class="ui  submit big !uppercase button green ">Submit</button>
            </div>
        </div>


    </div>


    <div class="progress">
        <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
            aria-valuemax="100"></div>
    </div>
    <div class="hidden wizardMessage bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
        role="alert">
    </div>
</div>

<script src="{{ asset('js/jquery.smartWizard.min.js') }}"></script>
<script type="text/javascript">
    $(function() {

        $("[required]").each(function() {
            let inputId = $(this).attr("id");
            let label = $(`label.required-input`);

            if (label.length && label.find(".required-star").length === 0) {
                label.append("<span class='text-red-500  required-star'> *</span>");
            }
        });

        $('#' + @js($id)).smartWizard({
            selected: 0, // Initial selected step, 0 = first step
            theme: 'dots', // theme for the wizard, related css need to include for other than default theme
            justified: true, // Nav menu justification. true/false
            autoAdjustHeight: true, // Automatically adjust content height
            backButtonSupport: true, // Enable the back button support
            enableUrlHash: true, // Enable selection of the step based on url hash
            transition: {
                animation: 'slideHorizontal', // Animation effect on navigation, none|fade|slideHorizontal|slideVertical|slideSwing|css(Animation CSS class also need to specify)
                speed: '400', // Animation speed. Not used if animation is 'css'
                easing: '', // Animation easing. Not supported without a jQuery easing plugin. Not used if animation is 'css'
                prefixCss: '', // Only used if animation is 'css'. Animation CSS prefix
                fwdShowCss: '', // Only used if animation is 'css'. Step show Animation CSS on forward direction
                fwdHideCss: '', // Only used if animation is 'css'. Step hide Animation CSS on forward direction
                bckShowCss: '', // Only used if animation is 'css'. Step show Animation CSS on backward direction
                bckHideCss: '', // Only used if animation is 'css'. Step hide Animation CSS on backward direction
            },
            toolbar: {
                position: 'both', // none|top|bottom|both
                showNextButton: true, // show/hide a Next button
                showPreviousButton: true, // show/hide a Previous button
                extraHtml: '' // Extra html to show on toolbar
            },
        });

        function setErrorStep(stepNumber) {
            $('#' + @js($id)).smartWizard('setError', {
                stepnum: stepNumber,
                iserror: true
            });
        }

        // Function to show a message
        function displayWizardMessage(message) {
            $('.wizardMessage')
                .text(message)
                .show();
        }

        $('#' + @js($id)).on("leaveStep", function(e, anchorObject, currentStepIdx,
            nextStepIdx, stepDirection) {
            // Validate only on forward movement
            if (stepDirection == 'forward') {
                let form = document.getElementById('app-form-' + (currentStepIdx + 1));
                if (form) {
                    if (!form.checkValidity()) {
                        form.classList.add('was-validated');
                        $('.invalid-feedback').css('display', 'block')
                        $('#' + @js($id)).smartWizard("setState", [currentStepIdx],
                            'error');
                        $('#' + @js($id)).smartWizard('fixHeight');
                        setErrorStep(currentStepIdx);
                        displayWizardMessage(
                            `Please provide required detail for step ${currentStepIdx+1}. * means field is required.`
                            )

                        return false;
                    }
                    $('.invalid-feedback').css('display', 'none')
                    $('#' + @js($id)).smartWizard("unsetState", [currentStepIdx],
                        'error');
                    $('.wizardMessage').css('display', 'none')
                }
            }
        });

    })
</script>
