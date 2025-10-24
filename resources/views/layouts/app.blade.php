<!DOCTYPE html>
<html lang="id">
<head>
    @include('includes.head')
</head>
<body class="cv-body">
    @include('includes.navbar')
    
    <main class="container-fluid px-0">
        @yield('content')
    </main>
    
    @include('includes.footer')
    
    @stack('scripts')
</body>
</html>