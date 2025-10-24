@extends('layouts.app')

@section('content')
<div class="cv-container">
    <!-- Sidebar -->
    <div class="cv-sidebar">
        @component('components.sidebar')
            @slot('name', $personalInfo['name'] ?? 'Mathius Ronald Kuncoro Jati')
            @slot('title', $personalInfo['title'] ?? 'Mahasiswa & Developer')
            @slot('email', $personalInfo['email'] ?? 'mathiusjati19@gmail.com')
            @slot('phone', $personalInfo['phone'] ?? '081227682833')
            @slot('address', $personalInfo['address'] ?? 'Jl. Persandian, Purwoharjo, Samigaluh, Kulon Progo, DIY')
            @slot('photo', $personalInfo['photo'] ?? '/images/mathius-profile.jpg')
        @endcomponent
    </div>
    
    <!-- Main Content -->
    <div class="cv-main-content">
        @yield('cv-content')
    </div>
</div>
@endsection