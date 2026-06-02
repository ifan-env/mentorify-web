<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <title>Mentorify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F6F2FF] font-sans">

    <div class="flex">
        {{-- Sidebar --}}
        @include('components.sidebar-tutor')

        {{-- Main Content --}}
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>

</body>

</html>