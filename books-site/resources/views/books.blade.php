<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Каталог книг</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f1ea; margin: 0; color: #2b2b2b; }
        .wrap { max-width: 640px; margin: 40px auto; padding: 0 16px; }
        h1 { margin-bottom: 4px; }
        .card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.08); margin-bottom: 24px; }
        input, button { width: 100%; padding: 10px; margin: 6px 0; box-sizing: border-box; font-size: 15px; }
        input { border: 1px solid #ccc; border-radius: 6px; }
        button { background: #7a4b2a; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
        button:hover { background: #5e3920; }
        .ok { background: #e3f4e3; color: #1d6b1d; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .err { background: #fbe4e4; color: #a11; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .err p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>📚 Каталог книг</h1>

    <div class="card">
        <h3>Додати книгу</h3>

        @if (session('success'))
            <div class="ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="err">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('books') }}">
            @csrf
            <input name="title" placeholder="Назва" value="{{ old('title') }}">
            <input name="author" placeholder="Автор" value="{{ old('author') }}">
            <input name="year" type="number" placeholder="Рік видання" value="{{ old('year') }}">
            <button type="submit">Додати</button>
        </form>
    </div>

    <div class="card">
        <h3>Список книг</h3>
        @if ($books->isEmpty())
            <p>Поки що порожньо.</p>
        @else
            <table>
                <tr><th>Назва</th><th>Автор</th><th>Рік</th></tr>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->year }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
</div>
</body>
</html>
