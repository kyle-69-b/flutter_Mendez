<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cart Page</title>
    <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>
    <script src="{{ asset('/js/bootstrap.bundle.min.js') }}"></script>
    <nav class="bg-warning p-3">
        <h1> This is the Cart Page</h1>
        <div>
        <li><a href="{{ route('home')}}">Home</a></li>
        <li><a href="{{ route('shop')}}">Shop</a></li>
        <li><a href="{{ route('cart')}}">Cart</a></li>
        </div>
    </nav>
    <div>
    <h4><p> For me MVC works like a trio where M for model which contains the data model etc,
        V means view where blade.php files are seen and it is the way to show the website whilst
        controller is for routing stuff etc
    </p>
 </h4>
    </div>
</body>
</html>
