<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACLEDA</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-blue-950">

    <div class="mx-auto w-full">
        <div class="mx-auto p-4 sm:px-0 sm:max-w-xl md:max-w-2xl lg:max-w-3xl xl:max-w-6xl space-y-6">
            
            {{-- Header --}}
            @include('header.index')

            {{-- Slide --}}
            @include('slide.index')

            {{-- Categories --}}
            @include('categories.index')

            {{-- Notification --}}
            <div class="w-full">
                @include('notification.index')
            </div>

            {{-- News --}}
            <div class="w-full">
                @include('news.index')
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
