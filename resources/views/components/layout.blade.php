
@props(
    [
        'title' => 'laracasts'
    ]
)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <style>
        nav > a{
            color: blue;
        }
        h1{
            color: red;
        }
        .max-w-400{
            
            max-width: 400px;
            margin: auto;
        }
        .card{
            background-color: gray;
            padding: 1rem;
            text-align:center;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
</head>
<body class="bg-gray-300 p-6 max-w-xl">
    {{-- <nav>
        <a href="/">Home</a>
        <a href="/about">About Us</a>
        <a href="/contact">contact</a>
    </nav> --}}
    <main>
         {{ $slot }}
    </main>
   
</body>
</html>