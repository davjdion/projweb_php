<?php

namespace App\Controllers;

use App\View;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use PDO;

class UserController {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function showLoginForm(Request $request, Response $response): Response {
        return View::render($response, 'pages/login', [
            'title' => 'Login'
        ]);
    }

    public function login(Request $request, Response $response): Response {
        $params = $request->getParsedBody();
        $email = $params['email'] ?? '';
        $password = $params['password'] ?? '';

        $stmt = $this->db->prepare("SELECT * FROM user WHERE email = ? AND password = ?");
        $stmt->execute([$email, $password]);
        $user = $stmt->fetch();

        if (!$user) {
            return View::render($response, 'pages/login', [
                'title' => 'Login',
                'error' => 'Invalid email or password'
            ]);
        }

        // Store user in session
        $_SESSION['user'] = $user;

        // Redirect to products page
        return $response
            ->withHeader('Location', url('products'))
            ->withStatus(302);
    }

    public function logout(Request $request, Response $response): Response {
        // Clear session
        session_destroy();

        // Redirect to home
        return $response
            ->withHeader('Location', url('/'))
            ->withStatus(302);
    }

}
