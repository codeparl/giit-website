<div class="w-full lg:w-[75%] mx-auto px-4 py-8 font-sans">
    <div x-data="app()" class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h1 class="text-2xl font-notobold text-gray-800 mb-6">Application Details</h1>

        <!-- Section 1: Study Program -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">1. Study Program Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">Study Program:</p>
                    <p class="text-gray-800">{{ $application->study_program }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Passport Photo:</p>
                    @if ($application->passport_photo)
                        <a data-name="{{ $application->formatted('passport_photo') }}"
                           data-file="{{ $application->passport_photo }}"
                           @click.prevent="download($event.target)"
                           href="{{ url('admin/website/applications/download') }}" download
                           class="text-blue-600 hover:underline flex items-center">
                            <img src="{{ $application->passport_photo }}" alt="Passport Photo"
                                 class="h-32 w-32 object-cover rounded mr-2">
                            Download Passport Photo
                        </a>
                    @else
                        <p class="text-gray-500">No photo uploaded</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section 2: Personal Info -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">2. Personal Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">Surname:</p>
                    <p class="text-gray-800">{{ $application->surname }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Given Name:</p>
                    <p class="text-gray-800">{{ $application->given_name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Other Names:</p>
                    <p class="text-gray-800">{{ $application->other_names ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Gender:</p>
                    <p class="text-gray-800">{{ $application->gender }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Date of Birth:</p>
                    <p class="text-gray-800">{{ $application->date_of_birth->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">ID Proof:</p>
                    @if ($application->id_proof)
                        <a data-name="{{ $application->formatted('id_proof') }}"
                           data-file="{{ $application->id_proof }}"
                           @click.prevent="download($event.target)"
                           href="{{ url('admin/website/applications/download') }}" download
                           class="text-blue-600 hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                 fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                            Download ID Document
                        </a>
                    @else
                        <p class="text-gray-500">No document uploaded</p>
                    @endif
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Residence:</p>
                    <p class="text-gray-800">{{ $application->residence }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">District:</p>
                    <p class="text-gray-800">{{ $application->district }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Nationality:</p>
                    <p class="text-gray-800">{{ $application->nationality }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Email:</p>
                    <p class="text-gray-800">{{ $application->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Phone:</p>
                    <p class="text-gray-800">{{ $application->phone }}</p>
                </div>
            </div>
        </div>

        <!-- Section 3: Course Program -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">3. Course Program</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">First Choice:</p>
                    <p class="text-gray-800">{{ $application->first_choice ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Second Choice:</p>
                    <p class="text-gray-800">{{ $application->second_choice ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Session of Study:</p>
                    <p class="text-gray-800">{{ $application->session_of_study }}</p>
                </div>
            </div>
        </div>

        <!-- Section 4: Academic Qualifications -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">4. Academic Qualifications</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">UCE Certificate:</p>
                    @if ($application->uce)
                        <a data-name="{{ $application->formatted('uce') }}"
                           data-file="{{ $application->uce }}"
                           @click.prevent="download($event.target)"
                           href="{{ url('admin/website/applications/download') }}" download
                           class="text-blue-600 hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                 fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                            Download UCE Certificate
                        </a>
                    @else
                        <p class="text-gray-500">No document uploaded</p>
                    @endif
                </div>

                <div>
                    <p class="text-gray-600 font-notobold">UACE Certificate:</p>
                    @if ($application->uace)
                        <a data-name="{{ $application->formatted('uace') }}"
                           data-file="{{ $application->uace }}"
                           @click.prevent="download($event.target)"
                           href="{{ url('admin/website/applications/download') }}" download
                           class="text-blue-600 hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                 fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                            Download UACE Certificate
                        </a>
                    @else
                        <p class="text-gray-500">No document uploaded</p>
                    @endif
                </div>

                <div>
                    <p class="text-gray-600 font-notobold">Former School:</p>
                    <p class="text-gray-800">{{ $application->former_school ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-gray-600 font-notobold">Transcript:</p>
                    @if ($application->transcript)
                        <a data-name="{{ $application->formatted('transcript') }}"
                           data-file="{{ $application->transcript }}"
                           @click.prevent="download($event.target)"
                           href="{{ url('admin/website/applications/download') }}" download
                           class="text-blue-600 hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                 fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                            Download Transcript
                        </a>
                    @else
                        <p class="text-gray-500">No document uploaded</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section 5: Guardian Info -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">5. Guardian Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">Guardian's Name:</p>
                    <p class="text-gray-800">{{ $application->guardians }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Guardian's Residence:</p>
                    <p class="text-gray-800">{{ $application->guardian_residence ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Guardian's Occupation:</p>
                    <p class="text-gray-800">{{ $application->guardian_occupation ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">Guardian's Contact:</p>
                    <p class="text-gray-800">{{ $application->guardian_contact ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Section 6: Additional Info -->
        <div class="ui segment mb-6">
            <h2 class="ui header text-lg font-notobold mb-4">6. Additional Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 font-notobold">Hostel Required:</p>
                    <p class="text-gray-800">{{ $application->hostel ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-notobold">How Did You Hear About Us:</p>
                    <p class="text-gray-800">{{ $application->how_did_you_hear ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <a href="{{ url('admin/website/applications') }}"
                class="ui button bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded font-notobold">
                Back to List
            </a>
        </div>
    </div>
</div>

<script>
    function app() {
        return {
            download(button) {
                const url = button.href;
                const requestedFile = button.dataset.file;
                const name = button.dataset.name;

                axios({
                    method: "POST",
                    url: url,
                    params: {
                        file: requestedFile,
                        name: name
                    },
                    responseType: 'blob',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then((response) => {
                    const blob = response.data;
                    let filename = requestedFile || 'download';

                    const dispo = response.headers['content-disposition'];
                    if (dispo) {
                        const m = dispo.match(/filename\*=UTF-8''([^;]+)|filename="?([^";]+)"?/i);
                        if (m) filename = decodeURIComponent(m[1] || m[2]);
                    }

                    const href = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = href;
                    a.download = name || filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    URL.revokeObjectURL(href);
                }).catch((err) => {
                    console.error(err);
                    alert('Failed to download file.');
                });
            }
        }
    }
</script>
