<?php

class ApiResponse
{
    public static function success($data = null, $message = 'Succès', $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
    }

    public static function error($message = 'Erreur', $code = 400, $errors = null)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        return json_encode($response, JSON_UNESCAPED_UNICODE);
    }

    public static function created($data = null, $message = 'Créé avec succès')
    {
        return self::success($data, $message, 201);
    }

    public static function notFound($message = 'Ressource non trouvée')
    {
        return self::error($message, 404);
    }

    public static function unauthorized($message = 'Non autorisé')
    {
        return self::error($message, 401);
    }

    public static function forbidden($message = 'Accès interdit')
    {
        return self::error($message, 403);
    }

    public static function unprocessable($message = 'Données invalides', $errors = null)
    {
        return self::error($message, 422, $errors);
    }

    public static function serverError($message = 'Erreur serveur')
    {
        return self::error($message, 500);
    }

    public static function paginated($items, $total, $page, $per_page, $message = 'Succès')
    {
        $total_pages = ceil($total / $per_page);
        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $items,
            'pagination' => [
                'total' => $total,
                'per_page' => $per_page,
                'page' => $page,
                'total_pages' => $total_pages
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
    }
}
?>
