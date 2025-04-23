<div class="flex items-  p-0 text-gray-700 text-center w-full justify-start flex-col ">
    <img width="50" class="align-middle text-center block mx-auto" src="{{ asset('images/phd/user.png') }}" alt="{{ Auth::user()->name }}">
    <span>{{ Auth::user()->name }}</span>
    <hr>
    <div class="flex flex-col w-full">
        <a class="border p-2 hover:underline block" href="{{ route('profile.edit') }}"> <i class="fas fa-user  "></i>
            Profile
        </a>

            <a class="border p-2 hover:underline block" href="{{ route('dashboard') }}"> <i class="fas fa-th-large   "></i>
                Dashboard </a>

            <a role="button" aria-label="Log out" @click.prevent="document.getElementById('logout-form').submit();"
                class="border rounded-b-lg p-2 hover:underline block   ">
                <i class="fas fa-power-off fa-sm   "></i> Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
    </div>


</div>
