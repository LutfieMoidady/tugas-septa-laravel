<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Portal Kampus</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 40px 16px; font-family: Arial, sans-serif; color: #263749; background: #f4f6f9; }
        .card { max-width: 650px; margin: auto; padding: 28px; background: white; border-radius: 10px; box-shadow: 0 4px 16px #0001; }
        h1 { font-size: 24px; margin-top: 0; }
        label { display: block; margin: 16px 0 6px; font-weight: bold; }
        input, select { width: 100%; padding: 11px; border: 1px solid #bac5d1; border-radius: 5px; font: inherit; }
        button, .btn { display: inline-block; margin-top: 16px; padding: 11px 16px; background: #2463a6; border: 0; border-radius: 5px; color: white; text-decoration: none; font: inherit; cursor: pointer; }
        .logout { background: #b83232; }
        a { color: #205b98; }
        .success, .error, .menu { padding: 14px; border-radius: 5px; margin: 16px 0; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .menu { background: #f1f5f9; }
        .badge { padding: 5px 10px; border-radius: 20px; color: white; background: #21804b; display: inline-block; }
        .staff { background: #a64d08; }
        nav { margin: 20px 0; display: flex; flex-wrap: wrap; gap: 12px; }
    </style>
</head>
<body>
    <main class="card">
        @if (session('sukses'))
            <div class="success" role="status">{{ session('sukses') }}</div>
        @endif
        @if ($errors->any())
            <div class="error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
