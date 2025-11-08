<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Books - List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Books</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Published</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author?->name ?? '-' }}</td>
                    <td>{{ optional($book->published_at)->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ number_format($book->price, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5">No books found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
