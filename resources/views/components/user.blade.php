<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>{{ $title ?? 'TimiHomes' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>

   @include('sections.header')    
        <!-- Page Content -->
        <main class="flex-1 bg-sky-200/50 overflow-y-auto">
            <div class="pt-[56px] sm:pt-[72px]">
            {{ $slot }}
        </div>
        </main>
  @include('sections.footer')

    @livewireScripts
</body>
</html>
