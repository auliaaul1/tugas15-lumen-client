<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private Client $http;

    public function __construct()
    {
        $this->http = new Client([
            'base_uri' => 'https://dummyjson.com/',
            'timeout' => 10,
            'verify' => false,
        ]);
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $this->startSession();

        $deletedIds = $_SESSION['deleted_ids'] ?? [];
        $customItems = $_SESSION['custom_items'] ?? [];

        try {
            $res = $this->http->get('products', ['query' => ['limit' => 20]]);
            $apiProducts = json_decode((string) $res->getBody(), true)['products'] ?? [];
        } catch (RequestException $e) {
            $apiProducts = [];
        }

        $merged = [];
        foreach ($customItems as $item) {
            if (!in_array((int) $item['id'], $deletedIds, true)) {
                $merged[(int) $item['id']] = $item;
            }
        }

        foreach ($apiProducts as $prod) {
            $id = (int) $prod['id'];
            if (!in_array($id, $deletedIds, true) && !isset($merged[$id])) {
                $merged[$id] = $prod;
            }
        }

        $success = $_SESSION['flash_success'] ?? null;
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        return view('items.index', [
            'items' => array_values($merged),
            'user' => $_SESSION['auth_user'] ?? null,
            'success' => $success,
            'error' => $error,
        ]);
    }

    public function create()
    {
        $this->startSession();
        return view('items.create');
    }

    public function store(Request $request)
    {
        $this->startSession();

        $title = trim((string) $request->input('title'));
        $price = $request->input('price');
        $category = trim((string) $request->input('category'));
        $description = trim((string) $request->input('description', ''));

        if ($title === '' || !is_numeric($price) || $category === '') {
            $_SESSION['flash_error'] = 'Judul, harga (angka), dan kategori wajib diisi.';
            return redirect('/items/create');
        }

        $payload = [
            'title' => $title,
            'price' => (float) $price,
            'category' => $category,
            'description' => $description,
        ];

        try {
            $res = $this->http->post('products/add', ['json' => $payload]);
            $created = json_decode((string) $res->getBody(), true);
        } catch (RequestException $e) {
            $created = $payload;
        }

        $created['id'] = (int) ($created['id'] ?? (time() + rand(100, 999)));
        $created = array_merge($payload, $created);

        $_SESSION['custom_items'][$created['id']] = $created;
        $_SESSION['flash_success'] = 'Data berhasil ditambahkan.';

        return redirect('/items');
    }

    public function show(int $id)
    {
        $this->startSession();

        $item = $this->findItem($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Data tidak ditemukan.';
            return redirect('/items');
        }

        return view('items.show', ['item' => $item]);
    }

    public function edit(int $id)
    {
        $this->startSession();

        $item = $this->findItem($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Data tidak ditemukan.';
            return redirect('/items');
        }

        return view('items.edit', ['item' => $item]);
    }

    public function update(Request $request, int $id)
    {
        $this->startSession();

        $title = trim((string) $request->input('title'));
        $price = $request->input('price');
        $category = trim((string) $request->input('category'));
        $description = trim((string) $request->input('description', ''));

        if ($title === '' || !is_numeric($price) || $category === '') {
            $_SESSION['flash_error'] = 'Judul, harga (angka), dan kategori wajib diisi.';
            return redirect("/items/{$id}/edit");
        }

        $payload = [
            'title' => $title,
            'price' => (float) $price,
            'category' => $category,
            'description' => $description,
        ];

        if ($id <= 200) {
            try {
                $this->http->put("products/{$id}", ['json' => $payload]);
            } catch (RequestException $e) {
                // Tetap simpan ke session mock jika API menolak ID simulasi
            }
        }

        $existing = $this->findItem($id) ?? ['id' => $id];
        $updated = array_merge($existing, $payload, ['id' => $id]);

        $_SESSION['custom_items'][$id] = $updated;
        $_SESSION['flash_success'] = 'Data berhasil diperbarui.';

        return redirect('/items');
    }

    public function destroy(int $id)
    {
        $this->startSession();

        if ($id <= 200) {
            try {
                $this->http->delete("products/{$id}");
            } catch (RequestException $e) {
                // Lanjut tandai terhapus di session
            }
        }

        unset($_SESSION['custom_items'][$id]);

        $deletedIds = $_SESSION['deleted_ids'] ?? [];
        if (!in_array($id, $deletedIds, true)) {
            $deletedIds[] = $id;
        }
        $_SESSION['deleted_ids'] = $deletedIds;
        $_SESSION['flash_success'] = 'Data berhasil dihapus.';

        return redirect('/items');
    }

    private function findItem(int $id): ?array
    {
        $deletedIds = $_SESSION['deleted_ids'] ?? [];
        if (in_array($id, $deletedIds, true)) {
            return null;
        }

        $customItems = $_SESSION['custom_items'] ?? [];
        if (isset($customItems[$id])) {
            return $customItems[$id];
        }

        try {
            $res = $this->http->get("products/{$id}");
            return json_decode((string) $res->getBody(), true);
        } catch (RequestException $e) {
            return null;
        }
    }
}
