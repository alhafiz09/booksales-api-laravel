<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <p>Di Dunia perfilman</p>

    @foreach ($films as $item)
    <ul>
        <li>{{ $item['title'] }}</li>
        <li>{{ $item['description'] }}</li>
        <li>{{ $item['price'] }}</li>
        <li>{{ $item['stock'] }}</li>
        <li>{{ $item['cover_film'] }}</li>
        <li>{{ $item['gendre_id'] }}</li>
        <li>{{ $item['sutradara_id'] }}</li>
    </ul>
    @endforeach 
</body>
</html>