<?php

/**
 * Generate a URL with the correct base path
 * 
 * @param string $path The path relative to the application root
 * @return string The full URL with base path
 */
function url(string $path = ''): string {
    $basePath = '/projweb_php/public';
    
    // Remove leading slash from path if present
    $path = ltrim($path, '/');
    
    // If path is empty, return just the base path
    if (empty($path)) {
        return $basePath;
    }
    
    return $basePath . '/' . $path;
}

/**
 * Redirect to a URL
 * 
 * @param string $path The path to redirect to
 */
function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

