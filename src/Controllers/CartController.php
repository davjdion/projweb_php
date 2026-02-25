<?php

namespace App\Controllers;

use App\View;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use PDO;

class CartController {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function index(Request $request, Response $response): Response {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            return $response
                ->withHeader('Location', url('login'))
                ->withStatus(302);
        }

        $userId = $_SESSION['user']['id'];

        // Get cart items with product and stock information
        $stmt = $this->db->prepare("
            SELECT
                c.id,
                c.cnt,
                p.id as product_id,
                p.name as product_name,
                p.description,
                s.unit_price,
                s.cnt as stock_cnt
            FROM cart_item c
            JOIN product p ON c.product_id = p.id
            LEFT JOIN stock s ON p.id = s.product_id
            WHERE c.user_id = ?
        ");
        $stmt->execute([$userId]);
        $cartItems = $stmt->fetchAll();

        return View::render($response, 'pages/cart', [
            'title' => 'Shopping Cart',
            'cartItems' => $cartItems
        ]);
    }

    public function add(Request $request, Response $response): Response {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            return $response
                ->withHeader('Location', url('login'))
                ->withStatus(302);
        }

        $data = $request->getParsedBody();
        $userId = $_SESSION['user']['id'];
        $productId = $data['product_id'] ?? null;
        $cnt = $data['cnt'] ?? 1;

        if (!$productId) {
            return $response
                ->withHeader('Location', url('products'))
                ->withStatus(302);
        }

        // Check if item already exists in cart
        $stmt = $this->db->prepare("SELECT * FROM cart_item WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existingItem = $stmt->fetch();

        if ($existingItem) {
            // Update quantity
            $newCnt = $existingItem['cnt'] + $cnt;
            $stmt = $this->db->prepare("UPDATE cart_item SET cnt = ? WHERE id = ?");
            $stmt->execute([$newCnt, $existingItem['id']]);
        } else {
            // Insert new item
            $stmt = $this->db->prepare("INSERT INTO cart_item (user_id, product_id, cnt) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $productId, $cnt]);
        }

        return $response
            ->withHeader('Location', url('cart'))
            ->withStatus(302);
    }

    public function update(Request $request, Response $response, array $args): Response {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            return $response
                ->withHeader('Location', url('login'))
                ->withStatus(302);
        }

        $id = $args['id'];
        $data = $request->getParsedBody();
        $cnt = $data['cnt'] ?? 1;

        $stmt = $this->db->prepare("UPDATE cart_item SET cnt = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$cnt, $id, $_SESSION['user']['id']]);

        return $response
            ->withHeader('Location', url('cart'))
            ->withStatus(302);
    }

    public function remove(Request $request, Response $response, array $args): Response {
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            return $response
                ->withHeader('Location', url('login'))
                ->withStatus(302);
        }

        $id = $args['id'];
        $stmt = $this->db->prepare("DELETE FROM cart_item WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user']['id']]);

        return $response
            ->withHeader('Location', url('cart'))
            ->withStatus(302);
    }
}
