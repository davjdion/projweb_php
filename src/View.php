<?php

namespace App;

use Psr\Http\Message\ResponseInterface as Response;

class View {
    private static string $viewsPath = __DIR__ . '/../views';

    public static function render(Response $response, string $template, array $data = []): Response {
        // Extract data to variables
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include the template file
        $templatePath = self::$viewsPath . '/' . $template . '.php';
        
        if (!file_exists($templatePath)) {
            throw new \Exception("Template not found: {$template}");
        }
        
        include $templatePath;
        
        // Get the buffered content
        $content = ob_get_clean();
        
        // Write to response
        $response->getBody()->write($content);
        
        return $response->withHeader('Content-Type', 'text/html');
    }

    public static function layout(string $title, string $content): string {
        ob_start();
        include self::$viewsPath . '/layouts/main.php';
        return ob_get_clean();
    }
}

