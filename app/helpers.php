<?php

if (!function_exists('msg')) {

    function msg(string $clave, array $params = []): string
    {
        static $mensajes = null;

        // Cargar una sola vez
        if ($mensajes === null) {

            $mensajes = [];

            $ruta = base_path('resources/messages/app.properties');

            if (file_exists($ruta)) {
                $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

                foreach ($lineas as $linea) {

                    // Ignorar comentarios
                    if (str_starts_with(trim($linea), '#')) {
                        continue;
                    }

                    // clave=valor
                    if (str_contains($linea, '=')) {
                        [$k, $v] = explode('=', $linea, 2);
                        $mensajes[trim($k)] = trim($v);
                    }
                }
            }
        }

        // Obtener mensaje
        $texto = $mensajes[$clave] ?? $clave;

        // Reemplazo de placeholders {0}, {1}, etc.
        foreach ($params as $i => $valor) {
            $texto = str_replace('{' . $i . '}', $valor, $texto);
        }

        return $texto;
    }

    /**
     * Generar link ordenable para tablas
     */
    if (!function_exists('sortableLink')) {
        function sortableLink(string $label, string $campo): string
        {
            $actualCampo = request('sort');
            $actualDir   = request('dir', 'asc');

            // Si es el mismo campo, alternar dirección
            $nuevoDir = ($actualCampo === $campo && $actualDir === 'asc') ? 'desc' : 'asc';

            $url = request()->fullUrlWithQuery([
                'sort' => $campo,
                'dir'  => $nuevoDir
            ]);

            // Agregar indicador visual de ordenamiento
            $icono = '';
            if ($actualCampo === $campo) {
                $icono = $actualDir === 'asc' ? ' ▲' : ' ▼';
            }

            return '<a href="'.$url.'" class="text-white text-decoration-none">'.$label.$icono.'</a>';
        }
    }
}
