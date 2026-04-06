<?php

namespace DoramaTracker\Controllers;

use DoramaTracker\Core\Controller;

class AuthController extends Controller
{
    public function showLogin(array $params): string
    {
        if ($this->currentUser) {
            $this->redirect('/dashboard');
        }
        return $this->render('auth/login');
    }

    public function login(array $params): string
    {
        if ($this->currentUser) {
            $this->redirect('/dashboard');
        }

        $body = $params['_request']['body'];
        $email = $body['email'] ?? '';
        $password = $body['password'] ?? '';

        if (empty($email) || empty($password)) {
            return $this->render('auth/login', ['error' => 'Email и пароль обязательны']);
        }

        if ($email === 'admin@example.com' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = 'admin';
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'admin';
            $this->redirect('/admin');
            return '';
        }

        if ($email === 'user@example.com' && $password === 'user123') {
            $_SESSION['user_id'] = 2;
            $_SESSION['username'] = 'user';
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';
            $this->redirect('/dashboard');
            return '';
        }

        return $this->render('auth/login', ['error' => 'Неверный email или пароль']);
    }

    public function showRegister(array $params): string
    {
        if ($this->currentUser) {
            $this->redirect('/dashboard');
        }
        return $this->render('auth/register');
    }

    public function register(array $params): string
    {
        if ($this->currentUser) {
            $this->redirect('/dashboard');
        }

        $body = $params['_request']['body'];
        $username = trim($body['username'] ?? '');
        $email = trim($body['email'] ?? '');
        $password = $body['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            return $this->render('auth/register', ['error' => 'Все поля обязательны']);
        }

        if (strlen($username) < 3) {
            return $this->render('auth/register', ['error' => 'Имя пользователя минимум 3 символа']);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->render('auth/register', ['error' => 'Некорректный email']);
        }

        if (strlen($password) < 6) {
            return $this->render('auth/register', ['error' => 'Пароль минимум 6 символов']);
        }

        return $this->render('auth/login', ['success' => 'Регистрация успешна! Теперь войдите.']);
    }

    public function logout(array $params): string
    {
        session_destroy();
        $this->redirect('/login');
        return '';
    }
}