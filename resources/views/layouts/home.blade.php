<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimiHomes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @livewireStyles
</head>
<body >

   @include('sections.header')    
  @include('sections.home')
  @include('sections.houses')
  @include('sections.service')
  @include('sections.review')
  @include('sections.faq')
  @include('sections.contact')
  @include('sections.footer')

    @livewireScripts
    <!-- AOS Animation Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 1000, // Animation duration in ms
            once: true,     // Run animation only once
            offset: 100     // Trigger animation earlier/later
        });
    });
</script>

</body>
</html>
