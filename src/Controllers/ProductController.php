<?php

namespace App\Controllers;

use App\View;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use PDO;

class ProductController {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function index(Request $request, Response $response): Response {
        // Get products with stock information
        $stmt = $this->db->query("
            SELECT p.id, p.name, p.description, p.img, s.cnt, s.unit_price
            FROM product p
            LEFT JOIN stock s ON p.id = s.product_id
        ");
        $products = $stmt->fetchAll();

        return View::render($response, 'pages/products', [
            'title' => 'Products',
            'products' => $products
        ]);
    }

    public function show(Request $request, Response $response, array $args): Response {
        $id = $args['id'];

        // Get product
        $stmt = $this->db->prepare("SELECT * FROM product WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            return $response
                ->withHeader('Location', '/products')
                ->withStatus(302);
        }

        // Get stock information
        $stmt = $this->db->prepare("SELECT * FROM stock WHERE product_id = ?");
        $stmt->execute([$id]);
        $stock = $stmt->fetch();

        return View::render($response, 'pages/product-detail', [
            'title' => $product['name'],
            'product' => $product,
            'stock' => $stock
        ]);
    }

}
