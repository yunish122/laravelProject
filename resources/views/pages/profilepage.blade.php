@extends('layouts.app')
@section('main-content')
    <section class="w-full flex flex-col gap-10 p-5">
        <h1 class="text-3xl font-bold">Profile</h1>

        <div class="border border-black/20 rounded-lg flex gap-5 flex-col justify-center items-start px-5 py-5" >
            <div class="flex justify-center items-center gap-5 mt-5">
                <div class="bg-black w-20 h-20 flex justify-center items-center rounded-[50%]">
                    <p class="text-white font-bold text-3xl">YM</p>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Yunish Manandhar</h2>
                    <a href="mailto:manandharunish2@gmail.com">manandharunish2@gmail.com</a>
                </div>                
            </div>


            {{-- name --}}
            <div class="flex flex-col gap-5 w-full mb-5 mt-5">
                <div class="w-full">
                    <p class="font-semibold text-xl">Full Name</p>
                    <div class="w-full rounded-lg bg-gray-300/40 border border-gray-400/40 py-2 px-4"> 
                        <p>Yunish Manandhar</p>
                    </div>                    
                </div>

                <div>
                    <p class="font-semibold text-xl">Email</p>
                    <div class="w-full rounded-lg bg-gray-300/40 border border-gray-400/40 py-2 px-4">
                        <p>manandharunish2@gmail.com</p>
                    </div>                    
                </div>

                <div>
                    <p class="font-semibold text-xl">Bio</p>
                    <div class="w-full h-20 rounded-lg bg-gray-300/40 border border-gray-400/40 py-2 px-4">
                        <p>Future Backend Developer</p>
                    </div>                    
                </div>
            </div>
        </div>
    </section>
@endsection