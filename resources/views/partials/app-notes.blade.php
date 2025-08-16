@php
    $admissionInfo =  loadJson('pages/application')['stepform'];
@endphp
<section class="max-w-5xl mx-auto p-6 space-y-8">
    {{-- Admission Requirements --}}
    <div class="ui segment shadow-lg rounded-lg p-6 bg-white">
        <h2 class="text-2xl heading !text-giit font-bold mb-4">{{ $admissionInfo['admission_requirements']['title'] }}</h2>
        <ul class="list-disc list-inside text-gray-700 space-y-1">
            @foreach ($admissionInfo['admission_requirements']['items'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Semester & Exam Regulations --}}
    <div class="ui segment shadow-lg rounded-lg p-6 bg-white">
        <h2 class="text-2xl heading !text-giit  font-bold mb-4">{{ $admissionInfo['semester_and_examinations_regulations']['title'] }}</h2>
        <ol class="list-decimal list-inside text-gray-700 space-y-2">
            @foreach ($admissionInfo['semester_and_examinations_regulations']['rules'] as $rule)
                <li>{{ $rule }}</li>
            @endforeach
        </ol>
    </div>

    {{-- Important to Note --}}
    <div class="ui segment shadow-lg rounded-lg p-6 bg-yellow-50 border-l-4 border-yellow-400">
        <h2 class="text-2xl heading !text-giit  font-bold mb-2">{{ $admissionInfo['important_to_note']['title'] }}</h2>
        <p class="text-gray-800">{{ $admissionInfo['important_to_note']['note'] }}</p>
    </div>

    {{-- Declaration by Applicant --}}
    <div class="ui segment shadow-lg rounded-lg p-6 bg-green-50 border-l-4 border-green-400">
        <h2 class="text-2xl font-bold heading !text-giit  mb-2">{{ $admissionInfo['declaration_by_applicant']['title'] }}</h2>
        <p class="text-gray-800">{{ $admissionInfo['declaration_by_applicant']['statement'] }}</p>
    </div>
</section>
