<?php
/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * INDEX API - Routeur principal de l'API REST
 * ═══════════════════════════════════════════════════════════════════════════════
 * 
 * Point d'entrée de toute l'API REST
 * Gère le parsing des routes et le dispatch vers les bons contrôleurs
 * 
 * Format des routes:
 *   GET    /api/tournois
 *   GET    /api/tournois/{id}
 *   POST   /api/tournois
 *   PUT    /api/tournois/{id}
 *   DELETE /api/tournois/{id}
 *   
 *   GET    /api/equipes
 *   GET    /api/equipes/{id}
 *   POST   /api/equipes
 *   PUT    /api/equipes/{id}
 *   DELETE /api/equipes/{id}
 *   POST   /api/equipes/{id}/points
 *   
 *   GET    /api/matchs
 *   GET    /api/matchs/{id}
 *   GET    /api/tournois/{id}/matchs
 *   POST   /api/matchs
 *   PUT    /api/matchs/{id}/scores
 *   DELETE /api/matchs/{id}
 *   GET    /api/matchs/{id}/winner
 *   
 *   GET    /api/membres
 *   GET    /api/membres/{id}
 *   POST   /api/membres
 *   PUT    /api/membres/{id}
 *   DELETE /api/membres/{id}
 */

// ═══════════════════════════════════════════════════════════════════════════════
// FORCER LA RÉCUPÉRATION DU HEADER AUTHORIZATION (problème Apache CGI/FastCGI)
// ═══════════════════════════════════════════════════════════════════════════════
if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
    // Méthode 1: apache_request_headers
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $_SERVER['HTTP_AUTHORIZATION'] = $value;
                break;
            }
        }
    }
    // Méthode 2: getallheaders
    if (!isset($_SERVER['HTTP_AUTHORIZATION']) && function_exists('getallheaders')) {
        $headers = getallheaders();
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $_SERVER['HTTP_AUTHORIZATION'] = $value;
                break;
            }
        }
    }
    // Méthode 3: REDIRECT_HTTP_AUTHORIZATION (depuis .htaccess)
    if (!isset($_SERVER['HTTP_AUTHORIZATION']) && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $_SERVER['HTTP_AUTHORIZATION'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ⭐ FORCER LE HEADER JSON IMMÉDIATEMENT ⭐
header('Content-Type: application/json; charset=utf-8');

// Configuration CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Gérer les requêtes OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/ApiResponse.php';
require_once __DIR__ . '/AuthAPI.php';
require_once __DIR__ . '/TournoiAPI.php';
require_once __DIR__ . '/EquipeAPI.php';
require_once __DIR__ . '/MatchAPI.php';
require_once __DIR__ . '/MembreAPI.php';
require_once __DIR__ . '/UserAPI.php';
require_once __DIR__ . '/RoundAPI.php';
require_once __DIR__ . '/../modeles/JWTManager.php';

// Récupérer la méthode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Récupérer le PATH_INFO
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Si c'est la racine, afficher la page d'accueil
if ($path === '/ap-armee-final/api' || $path === '/ap-armee-final/api/' || $path === '/a/ap-armee/api' || $path === '/a/ap-armee/api/' || $path === '/ap-armee/api' || $path === '/ap-armee/api/' || $path === '/api' || $path === '/api/') {
    require_once __DIR__ . '/welcome.php';
    exit;
}

// Retirer le préfixe dynamique basé sur le chemin du script
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
if ($scriptDir !== '' && strpos($path, $scriptDir) === 0) {
    $path = substr($path, strlen($scriptDir));
} else {
    // Retirer le préfixe /a/ap-armee/api/ ou /ap-armee/api/ (fallbacks historiques)
    $base_path = '/a/ap-armee/api';
    if (strpos($path, $base_path) === 0) {
        $path = substr($path, strlen($base_path));
    } else {
        $base_path = '/ap-armee/api';
        if (strpos($path, $base_path) === 0) {
            $path = substr($path, strlen($base_path));
        }
    }
}

// Retirer les slashes au début et à la fin
$path = trim($path, '/');

// Splitter le path par /
$segments = array_filter(explode('/', $path));
$segments = array_values($segments); // Réindexer le tableau

// Récupérer les données JSON du body
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// Vérifier qu'il y a au moins un segment
if (empty($segments)) {
    echo ApiResponse::error('Route non trouvée', 404);
    exit;
}

// Routes publiques (pas besoin d'authentification)
$publicRoutes = ['auth'];
$isPublicRoute = isset($segments[0]) && in_array($segments[0], $publicRoutes);

// Vérifier l'authentification pour les routes protégées
if (!$isPublicRoute) {
    $token = JWTManager::getTokenFromRequest();
    
    if (!$token) {
        echo ApiResponse::unauthorized('Token d\'authentification requis');
        exit;
    }
    
    $payload = JWTManager::validateToken($token);
    if (!$payload) {
        echo ApiResponse::unauthorized('Token invalide ou expiré');
        exit;
    }
}

// Route: /api/auth
if (isset($segments[0]) && $segments[0] === 'auth') {
    if (!isset($segments[1])) {
        echo ApiResponse::error('Route non trouvée', 404);
        exit;
    }
    // /api/auth/token - OAuth2 Password Token
    elseif ($segments[1] === 'token') {
        if ($method === 'POST') {
            echo AuthAPI::getToken($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
    // /api/auth/login - User login
    elseif ($segments[1] === 'login') {
        if ($method === 'POST') {
            echo AuthAPI::login($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
    // /api/auth/register - Register a new user
    elseif ($segments[1] === 'register') {
        if ($method === 'POST') {
            echo AuthAPI::register($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
    // /api/auth/me - Get current authenticated user
    elseif ($segments[1] === 'me') {
        if ($method === 'GET') {
            echo AuthAPI::getCurrentUser();
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
    // Route d'auth non trouvée
    else {
        echo ApiResponse::error('Route non trouvée', 404);
    }
    exit;
}
// Route: /api/tournois
elseif ($segments[0] === 'tournois') {
    if (!isset($segments[1])) {
        // /api/tournois - List ou Create
        if ($method === 'GET') {
            echo TournoiAPI::list();
        } elseif ($method === 'POST') {
            echo TournoiAPI::create($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    } else {
        $id = $segments[1];
        
        // /api/tournois/{id} - Get, Update ou Delete
        if (!isset($segments[2])) {
            if ($method === 'GET') {
                echo TournoiAPI::get($id);
            } elseif ($method === 'PUT') {
                echo TournoiAPI::update($id, $input);
            } elseif ($method === 'DELETE') {
                echo TournoiAPI::delete($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/tournois/{id}/matchs - Get matchs d'un tournoi
        elseif ($segments[2] === 'matchs') {
            if ($method === 'GET') {
                echo MatchAPI::getByTournoi($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/tournois/{id}/equipes - Get équipes d'un tournoi
        elseif ($segments[2] === 'equipes') {
            if ($method === 'GET') {
                echo EquipeAPI::listByTournoi($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/tournois/{id}/rounds - Get manches d'un tournoi
        elseif ($segments[2] === 'rounds') {
            if ($method === 'GET') {
                echo RoundAPI::listByTournoi($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
    }
    exit;
}
// Route: /api/equipes
elseif ($segments[0] === 'equipes') {
    if (!isset($segments[1])) {
        // /api/equipes - List ou Create
        if ($method === 'GET') {
            echo EquipeAPI::list();
        } elseif ($method === 'POST') {
            echo EquipeAPI::create($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    } else {
        $id = $segments[1];
        
        // /api/equipes/{id}/points - Add points
        if (isset($segments[2]) && $segments[2] === 'points') {
            if ($method === 'POST') {
                echo EquipeAPI::addPoints($id, $input);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/equipes/{id} - Get, Update ou Delete
        else {
            if ($method === 'GET') {
                echo EquipeAPI::get($id);
            } elseif ($method === 'PUT') {
                echo EquipeAPI::update($id, $input);
            } elseif ($method === 'DELETE') {
                echo EquipeAPI::delete($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
    }
}
// Route: /api/matchs
elseif ($segments[0] === 'matchs') {
    if (!isset($segments[1])) {
        // /api/matchs - List ou Create
        if ($method === 'GET') {
            echo MatchAPI::list();
        } elseif ($method === 'POST') {
            echo MatchAPI::create($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    } else {
        $id = $segments[1];
        
        // /api/matchs/{id}/scores - Update scores
        if (isset($segments[2]) && $segments[2] === 'scores') {
            if ($method === 'PUT') {
                echo MatchAPI::updateScores($id, $input);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/matchs/{id}/winner - Get winner
        elseif (isset($segments[2]) && $segments[2] === 'winner') {
            if ($method === 'GET') {
                echo MatchAPI::getWinner($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
        // /api/matchs/{id} - Get ou Delete
        else {
            if ($method === 'GET') {
                echo MatchAPI::get($id);
            } elseif ($method === 'DELETE') {
                echo MatchAPI::delete($id);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
    }
}
// Route: /api/rounds
elseif ($segments[0] === 'rounds') {
    if (!isset($segments[1])) {
        if ($method === 'GET') {
            echo RoundAPI::list();
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    } else {
        $id = $segments[1];
        if ($method === 'GET') {
            echo RoundAPI::get($id);
        } elseif ($method === 'PUT') {
            echo RoundAPI::updateScore($id, $input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
}
// Route: /api/users
elseif ($segments[0] === 'users') {
    if (!isset($segments[1])) {
        echo ApiResponse::error('Route non trouvée', 404);
    } else {
        $id = $segments[1];
        if (isset($segments[2]) && $segments[2] === 'password') {
            if ($method === 'PUT') {
                echo UserAPI::updatePassword($id, $input);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        } else {
            if ($method === 'GET') {
                echo UserAPI::get($id);
            } elseif ($method === 'PUT') {
                echo UserAPI::update($id, $input);
            } else {
                echo ApiResponse::error('Méthode non autorisée', 405);
            }
        }
    }
}
// Route: /api/membres
elseif ($segments[0] === 'membres') {
    if (!isset($segments[1])) {
        // /api/membres - List ou Create
        if ($method === 'GET') {
            echo MembreAPI::list();
        } elseif ($method === 'POST') {
            echo MembreAPI::create($input);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    } else {
        $id = $segments[1];
        
        // /api/membres/{id} - Get, Update ou Delete
        if ($method === 'GET') {
            echo MembreAPI::get($id);
        } elseif ($method === 'PUT') {
            echo MembreAPI::update($id, $input);
        } elseif ($method === 'DELETE') {
            echo MembreAPI::delete($id);
        } else {
            echo ApiResponse::error('Méthode non autorisée', 405);
        }
    }
    exit;
}
// Route non trouvée
else {
    echo ApiResponse::error('Route non trouvée', 404);
    exit;
}
?>
