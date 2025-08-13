@php
    // Load fees structure JSON
    $fees = loadJson('fees-structure');
@endphp

<section class="bg-[#6d306b] w-full lg:w-[75%] mx-auto p-6  my-8">
    <h2 class="text-2xl font-bold mb-6 text-center  text-white heading">
        Fees Structure 2025/2026
    </h2>

    {{-- Main Fees Structure Table --}}
    <h3 class="text-lg uppercase font-semibold mb-2">Programmes</h3>
    <table class="ui celled table !bg-transparent">
        <thead class=" bg-[#6d306b]">
            <tr>
                <th class="!bg-[#50214e] !text-white">Programme</th>
                <th class="!bg-[#50214e] !text-white">UGX per Semester</th>
                <th class="!bg-[#50214e] !text-white">KSHS per Semester</th>
                <th class="!bg-[#50214e] !text-white">USD per Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fees['Fees Structure 2025/2026 (Excludes Functional Fees)'] as $programme => $costs)
                <tr>
                    <td class=" !text-gray-300">{{ $programme }}</td>
                    <td class=" !text-gray-300">{{ $costs['UGX per Semester'] }}</td>
                    <td class=" !text-gray-300">{{ $costs['KSHS per Semester'] }}</td>
                    <td class=" !text-gray-300">{{ $costs['USD per Semester'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Bridging Programme Fees --}}
    <h3 class="text-lg uppercase font-semibold mt-6 mb-2">Bridging (Foundation Programmes - HEC)</h3>
    <table class="ui celled table !bg-transparent">
        <thead class="!bg-transparent">
            <tr>
                <th class="!bg-[#50214e] !text-white">UGX</th>
                <th class="!bg-[#50214e] !text-white">KSHS</th>
                <th class="!bg-[#50214e] !text-white">USD</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class=" !text-gray-300">{{ $fees['Bridging (Foundation Programmes - HEC)']['UGX'] }}</td>
                <td class=" !text-gray-300">{{ $fees['Bridging (Foundation Programmes - HEC)']['KSHS'] }}</td>
                <td class=" !text-gray-300">{{ $fees['Bridging (Foundation Programmes - HEC)']['USD'] }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Application Fees --}}
    <h3 class="text-lg uppercase font-semibold mt-6 mb-2">Application Fees</h3>
    <table class="ui celled table !bg-transparent">
        <thead class="!bg-transparent">
            <tr>
                <th class="!bg-[#50214e] !text-white">UGX</th>
                <th class="!bg-[#50214e] !text-white">KSHS</th>
                <th class="!bg-[#50214e] !text-white">USD</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class=" !text-gray-300">{{ $fees['Application Fees']['UGX'] }}</td>
                <td class=" !text-gray-300">{{ $fees['Application Fees']['KSHS'] }}</td>
                <td class=" !text-gray-300">{{ $fees['Application Fees']['USD'] }}</td>
            </tr>
        </tbody>
    </table>


</section>
