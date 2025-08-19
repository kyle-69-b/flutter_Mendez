<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shop Page</title>
     <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}"></script>
    <nav class="bg-secondary p-3">
        <h1> This is the Shop Page</h1>
        <div>
        <li><a href="{{ route('home')}}">Home</a></li>
        <li><a href="{{ route('shop')}}">Shop</a></li>
        <li><a href="{{ route('cart')}}">Cart</a></li>
        </div>
    </nav>
</body>
</html>
