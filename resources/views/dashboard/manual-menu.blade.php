
          {{-- manual menu --}}
          @php
          $activePage = '!text-[#b0bfce]';
          $part = url('portals/admin/school-management');

          if ($cPage == $part.'/user-guide') {
            //   $activePage = '!text-white active-page !bg-[#47525e]/70 border-white/50';
          }


          $p = Str::afterLast(Route::currentRouteName(),'.');
          $p = $p == 'admin' ? 'portals/'.$p.'/school-management/user-guide' :'portals/'.$p.'/user-guide';
      @endphp
          <ul>
            <li>
                <a class=" flex flex-col justify-center items-center  whitespace-normal {{ $activePage }}    group border-0 border-l-0 border-r-0 border-dotted border-transparent hover:border-white/50 hover:bg-[#47525e]/30 block  text-base hover:!text-white "
                href="{{ url($p) }}" title="user Guide">
                <i data-lucide="file-question"></i>
                <span class="m-item text-center">User <br> Guide</span>
            </a>
            </li>

            <li>
                <a class=" flex flex-col justify-center items-center  whitespace-normal {{ $activePage }}   leading-[30px] group border-0 border-l-0 border-r-0 border-dotted border-transparent hover:border-white/50 hover:bg-[#47525e]/30 block py-1 px-3 text-[14px] hover:!text-white "
                href="portals/staff" title="user Guide">
                <i data-lucide="user"></i>
                <span class="m-item text-center">Staff Portal</span>
            </a>
            </li>


            @can('run tasks')
            <li>
                <a class=" flex flex-col justify-center items-center  whitespace-normal {{ $activePage }}    group border-0 border-l-0 border-r-0 border-dotted border-transparent hover:border-white/50 hover:bg-[#47525e]/30 block text-base hover:!text-white "
                href="{{ url('portals/admin/school-management/run-tasks') }}" title="Run Tasks">
                <i data-lucide="refresh-ccw"></i>
                <span class="m-item text-center">Run Tasks</span>
            </a>
            </li>
            @endcan



        </ul>
        {{-- end of manual menu --}}
