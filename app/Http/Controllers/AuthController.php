<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLogin()
    {
        $this->startSession();

        if (!empty($_SESSION['auth_token'])) {
            return redirect('/items');
        }

        $error = $_SESSION['flash_error'] ?? null;
        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        return view('login', compact('error', 'success'));
    }

    public function login(Request $request)
    {
        $this->startSession();

        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        if ($username === '' || $password === '') {
            $_SESSION['flash_error'] = 'Username dan password wajib diisi.';
            return redirect('/login');
        }

        $client = new Client([
            'timeout' => 10,
            'verify' => false,
        ]);

        try {
            $response = $client->post('https://dummyjson.com/auth/login', [
                'json' => [
                    'username' => $username,
                    'password' => $password,
                ],
            ]);

            $data = json_decode((string) $response->getBody(), true);
            $token = $data['accessToken'] ?? $data['token'] ?? null;

            if (!$token) {
                $_SESSION['flash_error'] = 'Token login tidak ditemukan dari API.';
                return redirect('/login');
            }

            $_SESSION['auth_token'] = $token;
            $_SESSION['auth_user'] = [
                'username' => $data['username'] ?? $username,
                'name' => trim(($data['firstName'] ?? '') . ' ' . ($data['lastName'] ?? '')),
            ];

            return redirect('/items');
        } catch (RequestException $e) {
            $_SESSION['flash_error'] = 'Login gagal. Periksa username/password.';
            return redirect('/login');
        }
    }

    public function logout()
    {
        $this->startSession();
        unset($_SESSION['auth_token'], $_SESSION['auth_user'], $_SESSION['custom_items'], $_SESSION['deleted_ids']);
        $_SESSION['flash_success'] = 'Berhasil logout.';

        return redirect('/login');
    }
}
