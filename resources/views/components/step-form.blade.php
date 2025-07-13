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
    </ul>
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

                @if ($loop->last)
                    <div class=" w-full p-5">
                        <button @click="submit" type="button" class="ui submit button green ">Submit</button>
                    </div>
                @endif
            </div>
        @endforeach

    </div>


    <div class="progress">
        <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
            aria-valuemax="100"></div>
    </div>
</div>

<script src="{{ asset('js/jquery.smartWizard.min.js') }}"></script>
<script type="text/javascript">
    $(function() {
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

        $('#' + @js($id)).on("leaveStepp", function(e, anchorObject, currentStepIdx,
            nextStepIdx, stepDirection) {
            // Validate only on forward movement
            if (stepDirection == 'forward') {
                let form = document.getElementById('app-form-' + (currentStepIdx + 1));
                if (form) {
                    if (!form.checkValidity()) {
                        form.classList.add('was-validated');
                        $('.invalid-feedback').css('display','block')
                        $('#' + @js($id)).smartWizard("setState", [currentStepIdx],
                            'error');
                        $('#' + @js($id)).smartWizard('fixHeight');
                        return false;
                    }
                    $('.invalid-feedback').css('display','none')
                    $('#' + @js($id)).smartWizard("unsetState", [currentStepIdx],
                        'error');
                }
            }
        });

    })
</script>
