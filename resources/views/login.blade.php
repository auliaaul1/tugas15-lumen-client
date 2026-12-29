<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tugas 15 Lumen Client</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #fff;
            padding: 28px;
            border-radius: 8px;
            width: 340px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        h2 {
            margin: 0 0 18px;
            font-size: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 9px 10px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1d4ed8;
            color: #fff;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .hint {
            font-size: 12px;
            color: #555;
            margin-top: 12px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Login</h2>

        @if (!empty($error))
        <div class="alert-error">{{ $error }}</div>
        @endif

        @if (!empty($success))
        <div class="alert-success">{{ $success }}</div>
        @endif

        <form method="POST" action="/login">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>

        <div class="hint">Contoh akun DummyJSON: <code>emilys</code> / <code>emilyspass</code></div>
    </div>
</body>

</html>