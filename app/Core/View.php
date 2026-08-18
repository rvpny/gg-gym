<?php

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        $viewFile = dirname(__DIR__) . '/Views/' . ltrim($view, '/') . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View file [{$viewFile}] tidak ditemukan.");
        }

        // Extract variables for view scope
        extract($data, EXTR_SKIP);

        if ($layout !== null) {
            $layoutFile = dirname(__DIR__) . '/Views/' . ltrim($layout, '/') . '.php';
            if (!file_exists($layoutFile)) {
                throw new RuntimeException("Layout file [{$layoutFile}] tidak ditemukan.");
            }

            // Capture content in output buffer
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Render layout with injected content
            require $layoutFile;
        } else {
            require $viewFile;
        }
    }
}
