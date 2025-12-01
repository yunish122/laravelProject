@extends('layouts.base')

@section('main-wrapper')
    <main class="flex">
        @include('components.sidebar')
        @yield('main-content')
    </main>

@endsection

