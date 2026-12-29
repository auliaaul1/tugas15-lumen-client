<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data - Tugas 15</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background: #f4f6f9;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #1d4ed8;
            color: #fff;
        }

        .btn {
            padding: 7px 12px;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-logout {
            background: #dc2626;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="top">
        <div>
            <h2 style="margin:0;">Berhasil Login</h2>
            <small>Halo, {{ $user['name'] ?? $user['username'] ?? 'User' }}</small>
        </div>
        <form method="POST" action="/logout">
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['title'] }}</td>
                <td>{{ $item['category'] }}</td>
                <td>${{ number_format($item['price'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Data kosong.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>