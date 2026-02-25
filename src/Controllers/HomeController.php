<?php

namespace App\Controllers;

use App\View;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController {
    public function index(Request $request, Response $response): Response {
        return View::render($response, 'pages/home', [
            'title' => 'Home - ProjWeb Shop'
        ]);
    }
}

