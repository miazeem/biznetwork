<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config("app.name") }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F0FED2] h-screen">

    <header class="header fixed top-0  w-full">

        <div class="w-5xl mx-auto">

            <h1 class="text-2xl font-bold ">{{ config('app.name') }}</h1>

        </div>
       

    </header>
    <main class="w-full grid place-items-center h-screen">
        
        {{ $slot }}

    </main>
</body>
</html>