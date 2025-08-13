@php
    $entry = loadJson('entry_requirements');
@endphp
<section class="bg-white p-6 my-0">
    <h2 class="text-2xl font-bold mb-6 !text-giit heading text-center">Entry Requirements</h2>

    <div class="ui styled fluid accordion" id="entry-requirements">
        <!-- Bachelors -->
        <div
            class="title active  rounded-md p-3 !text-xl !text-giit !font-notomedium heading flex items-center justify-between">
            Bachelors
            <i class="plus icon"></i>
        </div>
        <div class="content active">
            <!-- Nested Accordion for countries -->
            <div class="ui styled fluid accordion">
                <div class="title flex justify-between items-center">
                    Uganda <i class="plus icon"></i>
                </div>
                <div class="content">
                    <ul class="list-disc ml-6">
                        @foreach ($entry['Entry Requirements']['Bachelors']['Uganda'] as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="title flex justify-between items-center">
                    Kenya <i class="plus icon"></i>
                </div>
                <div class="content">
                    <ul class="list-disc ml-6">
                        @foreach ($entry['Entry Requirements']['Bachelors']['Kenya'] as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="title flex justify-between items-center">
                    International <i class="plus icon"></i>
                </div>
                <div class="content">
                    <ul class="list-disc ml-6">
                        @foreach ($entry['Entry Requirements']['Bachelors']['International'] as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Diplomas -->
        <div
            class="title active bg-blue-100 rounded-md p-3 !text-xl !text-giit heading flex items-center justify-between">
            Diplomas
            <i class="plus icon"></i>
        </div>
        <div class="content active">
            <ul class="list-disc ml-6">
                @foreach ($entry['Entry Requirements']['Diplomas'] as $req)
                    <li>{{ $req }}</li>
                @endforeach
            </ul>
        </div>

        <!-- Certificates -->
        <div
            class="title active bg-blue-100 rounded-md p-3 !text-xl !text-giit heading flex items-center justify-between">
            Certificates
            <i class="plus icon"></i>
        </div>
        <div class="content active">
            <ul class="list-disc ml-6">
                @foreach ($entry['Entry Requirements']['Certificates'] as $req)
                    <li>{{ $req }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

@push('footer.js.accordion')
    <script>
        $(document).ready(function() {
            // Initialize accordion
            $('#entry-requirements').accordion({
                exclusive: false
            });

            // Change icon on open/close

            let changeIcon = ($this) => {
                const icon = $($this).find('i.icon');
                if ($($this).hasClass('active')) {
                    icon.removeClass('plus').addClass('minus');
                } else {
                    icon.removeClass('minus').addClass('plus');
                }
            }

            $('#entry-requirements .title').each(function() {
                changeIcon(this)
            })

            $('#entry-requirements').on('click', '.title', function() {
                changeIcon(this)
            });


        });
    </script>
@endpush
