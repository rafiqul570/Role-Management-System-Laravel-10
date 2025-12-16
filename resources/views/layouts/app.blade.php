<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Portfolio')</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
        }
        .hero{
            background: linear-gradient(to right, #4f46e5, #9333ea);
            color: white;
            padding: 100px 0;
        }
        .portfolio-card img{
            height: 200px;
            object-fit: cover;
        }
        footer{
            background:#111827;
            color:#9ca3af;
        }
    </style>
</head>
<body>

@include('layouts.partials.frontend-header')

@yield('content')

@include('layouts.partials.frontend-footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>