#!/usr/bin/env php
<?php
/**
 * Script para refactorizar vistas con header/footer compartidos
 */

$viewsDir = __DIR__ . '/../views';
$excludeDirs = ['partials', 'auth']; // Excluir estas carpetas

// Función para detectar CSS y JS
function detectAssets($content) {
    $css = [];
    $js = [];
    
    // Detectar CSS
    if (preg_match_all('/<link[^>]+href=["\'].*?\/css\/([^"\']+\.css)["\']/', $content, $matches)) {
        $css = $matches[1];
    }
    
    // Detectar JS
    if (preg_match_all('/<script[^>]+src=["\'].*?\/js\/([^"\']+\.js)["\']/', $content, $matches)) {
        $js = $matches[1];
    }
    
    return ['css' => $css, 'js' => $js];
}

// Función para extraer título
function detectTitle($content) {
    if (preg_match('/<title>(.*?)<\/title>/', $content, $match)) {
        return $match[1];
    }
    return 'Sistema de Inventario CAYEJERO';
}

// Función recursiva para procesar vistas
function processViews($dir, $excludeDirs) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir)
    );
    
    $processed = 0;
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $relativePath = str_replace($dir . DIRECTORY_SEPARATOR, '', $file->getPathname());
            
            // Saltar directorios excluidos
            $skip = false;
            foreach ($excludeDirs as $excludeDir) {
                if (strpos($relativePath, $excludeDir . DIRECTORY_SEPARATOR) === 0) {
                    $skip = true;
                    break;
                }
            }
            
            if ($skip) continue;
            
            $content = file_get_contents($file->getPathname());
            
            // Solo procesar si tiene <!DOCTYPE html>
            if (strpos($content, '<!DOCTYPE html>') === false) continue;
            
            echo "Procesando: $relativePath\n";
            
            $assets = detectAssets($content);
            $title = detectTitle($content);
            
            // Generar nuevo header
            $headerCode = "<?php \n";
            $headerCode .= "\$pageTitle = " . var_export($title, true) . ";\n";
            
            if (!empty($assets['css'])) {
                if (count($assets['css']) === 1) {
                    $headerCode .= "\$cssFile = " . var_export($assets['css'][0], true) . ";\n";
                } else {
                    $headerCode .= "\$cssFile = " . var_export($assets['css'][0], true) . ";\n";
                    array_shift($assets['css']);
                    if (!empty($assets['css'])) {
                        $headerCode .= "\$additionalCSS = " . var_export($assets['css'], true) . ";\n";
                    }
                }
            }
            
            if (!empty($assets['js'])) {
                if (count($assets['js']) === 1) {
                    $headerCode .= "\$jsFile = " . var_export($assets['js'][0], true) . ";\n";
                } else {
                    $headerCode .= "\$jsFile = " . var_export($assets['js'][0], true) . ";\n";
                    array_shift($assets['js']);
                    if (!empty($assets['js'])) {
                        $headerCode .= "\$additionalJS = " . var_export($assets['js'], true) . ";\n";
                    }
                }
            }
            
            $headerCode .= "include __DIR__ . '/partials/header.php'; \n?>\n";
            
            // Reemplazar el <head> completo
            $newContent = preg_replace(
                '/<!DOCTYPE html>.*?<\/head>\s*<body>/s',
                $headerCode,
                $content
            );
            
            // Reemplazar el cierre
            $newContent = preg_replace(
                '/<script[^>]+bootstrap\.bundle[^>]*>.*?<\/script>\s*<\/body>\s*<\/html>/s',
                "<?php include __DIR__ . '/partials/footer.php'; ?>",
                $newContent
            );
            
            // Guardar
            file_put_contents($file->getPathname(), $newContent);
            $processed++;
        }
    }
    
    return $processed;
}

$total = processViews($viewsDir, $excludeDirs);
echo "\n✅ Procesadas $total vistas\n";
