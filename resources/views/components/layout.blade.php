@props([
    'title' => 'laracasts',
])
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
</head>

<body class="text-primary">
    <div class="mt-3">
        <x-nav />
    </div>

    <main class="border mx-auto max-w-5xl w-full justify-center mt-6">
        {{ $slot }}
    </main>

</body>

</html>
