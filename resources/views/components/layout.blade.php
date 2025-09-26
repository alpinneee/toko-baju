<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>laravel 11</title>
    @vite('resources/css/app.css')
    
    <link href="styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>

<body class="h-full bg-gray-200 flex flex-col min-h-screen">
<div class="min-h-full flex-grow">
  <br>
  <x-navbar></x-navbar>
    

  <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{$slot}}
        </div>
  </main>
  
<x-footer></x-footer>
</div>


  
</body>
</html>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init();
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>