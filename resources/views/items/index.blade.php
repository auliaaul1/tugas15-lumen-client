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

        .actions-top {
            display: flex;
            gap: 8px;
            align-items: center;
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
            display: inline-block;
        }

        .btn-logout {
            background: #dc2626;
            color: #fff;
        }

        .btn-add {
            background: #16a34a;
            color: #fff;
        }

        .btn-view {
            background: #0284c7;
            color: #fff;
        }

        .btn-edit {
            background: #d97706;
            color: #fff;
        }

        .btn-delete {
            background: #dc2626;
            color: #fff;
        }

        .alert {
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .action-cell {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-cell form {
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="top">
        <div>
            <h2 style="margin:0;">Berhasil Login</h2>
            <small>Halo, {{ $user['name'] ?? $user['username'] ?? 'User' }}</small>
        </div>
        <div class="actions-top">
            <a href="/items/create" class="btn btn-add">+ Tambah Data</a>
            <form method="POST" action="/logout">
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </div>

    @if (!empty($success))
    <div class="alert alert-success">{{ $success }}</div>
    @endif

    @if (!empty($error))
    <div class="alert alert-error">{{ $error }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Price</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['title'] }}</td>
                <td>{{ $item['category'] }}</td>
                <td>${{ number_format($item['price'], 2) }}</td>
                <td>
                    <div class="action-cell">
                        <a href="/items/{{ $item['id'] }}" class="btn btn-view">View</a>
                        <a href="/items/{{ $item['id'] }}/edit" class="btn btn-edit">Edit</a>
                        <form method="POST" action="/items/{{ $item['id'] }}/delete" onsubmit="return confirm('Apakah yakin ingin menghapus?')">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Data kosong.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>