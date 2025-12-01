@extends('layouts.app')
@section('main-content')
    <section class="flex flex-col gap-5">
        <span>
            <h1 class="text-4xl font-bold">Welcome Home</h1>
            <h2 class="text-black/70">Your dashboard overview and statistics</h2>
        </span>
        <ul class="grid grid-cols-1 grid-row-1 md:grid-cols-4 gap-5">
            <li><x-cards name='Quick Stats' data='1234' description='Total Users' /></li>
            <li><x-cards name='Quick Stats' data='1234' description='Total Users' /></li>
            <li><x-cards name='Quick Stats' data='1234' description='Total Users' /></li>
        </ul>

        <div class="border border-black/60 rounded-lg px-5 py-2 flex flex-col gap-4">
            <h1 class="font-bold text-xl">Recent Activity</h1>
            
            <ul class="flex gap-4 flex-col">
                <li class="border-b border-black/20 pb-4">Activity 1</li>
                <li class="border-b border-black/20 pb-4">Activity 2</li>
                <li class="border-b border-black/20 pb-4">Activity 3</li>
            </ul>
        </div>    
    </section>

@endsection