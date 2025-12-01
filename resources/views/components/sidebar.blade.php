<aside class="p-5 flex items-start justify-start flex-col gap-5 w-1/5">
    <span class="">
        <h1 class="text-3xl font-bold">Dashboard</h1>
    </span>
    <ul class="w-full flex flex-col gap-2">
        <li class="group px-3 py-1 transition-all duration-100 ease-in-out hover:bg-black border-black rounded-md w-full hover:cursor-pointer"><a class="w-full  group-hover:text-white text-lg font-semibold" href="{{ route('homepage') }}">Home</a></li>
        <li class="group px-3 py-1 transition-all duration-100 ease-in-out hover:bg-black border-black rounded-md w-full hover:cursor-pointer"><a class="w-full  group-hover:text-white text-lg font-semibold" href="{{ route('profile') }}">Profile</a></li>
        <li class="group px-3 py-1 transition-all duration-100 ease-in-out hover:bg-black border-black rounded-md w-full hover:cursor-pointer"><a class="w-full  group-hover:text-white text-lg font-semibold" href="{{ route('settings') }}">Settings</a></li>
    </ul>
</aside>