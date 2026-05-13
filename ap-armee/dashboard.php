<?php
/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * DASHBOARD PRINCIPAL - NAVIGATION PAR ONGLETS
 * ═══════════════════════════════════════════════════════════════════════════════
 */

require_once __DIR__ . '/modeles/DAO/MembreDAO.php';
require_once __DIR__ . '/modeles/DAO/EquipeDAO.php';
require_once __DIR__ . '/modeles/DAO/MatchDAO.php';
require_once __DIR__ . '/modeles/DAO/TournioDAO.php';

// Récupérer l'onglet actif
$tab = $_GET['tab'] ?? 'membres';
$allowed_tabs = ['membres', 'equipes', 'matchs', 'tournois'];

if (!in_array($tab, $allowed_tabs)) {
    $tab = 'membres';
}

// Récupérer les données
$membres = MembreDAO::getAllMembres();
$equipes = EquipeDAO::getAllEquipes();
$matchs = MatchDAO::getAllMatchs() ?? [];
$tournois = TournioDAO::getAllTournois() ?? [];

// Traiter les actions POST
$message = '';
$typeMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $tab_action = $_POST['tab'] ?? 'membres';
    
    if ($tab_action === 'membres') {
        if ($action === 'delete' && isset($_POST['id'])) {
            if (MembreDAO::deleteMembre($_POST['id'])) {
                $message = 'Membre supprimé avec succès';
                $typeMessage = 'success';
                $membres = MembreDAO::getAllMembres();
            } else {
                $message = 'Erreur lors de la suppression';
                $typeMessage = 'error';
            }
        } elseif ($action === 'create') {
            $pseudo = $_POST['pseudo'] ?? '';
            $id_rel_3 = $_POST['id_rel_3'] ?? '';
            if (!empty($pseudo) && !empty($id_rel_3)) {
                if (MembreDAO::createMembre($pseudo, $id_rel_3)) {
                    $message = 'Membre créé avec succès';
                    $typeMessage = 'success';
                    $membres = MembreDAO::getAllMembres();
                } else {
                    $message = 'Erreur lors de la création';
                    $typeMessage = 'error';
                }
            }
        }
    } elseif ($tab_action === 'equipes') {
        if ($action === 'create') {
            $nom = $_POST['nom'] ?? '';
            if (!empty($nom)) {
                if (EquipeDAO::createEquipe($nom)) {
                    $message = 'Équipe créée avec succès';
                    $typeMessage = 'success';
                    $equipes = EquipeDAO::getAllEquipes();
                } else {
                    $message = 'Erreur lors de la création';
                    $typeMessage = 'error';
                }
            }
        } elseif ($action === 'delete' && isset($_POST['id'])) {
            if (EquipeDAO::deleteEquipe($_POST['id'])) {
                $message = 'Équipe supprimée avec succès';
                $typeMessage = 'success';
                $equipes = EquipeDAO::getAllEquipes();
            } else {
                $message = 'Erreur lors de la suppression';
                $typeMessage = 'error';
            }
        }
    } elseif ($tab_action === 'tournois') {
        if ($action === 'create') {
            $nom = $_POST['nom'] ?? '';
            $date = $_POST['date'] ?? '';
            if (!empty($nom)) {
                if (TournioDAO::createTournio($nom, 'Jeu', 2)) {
                    $message = 'Tournoi créé avec succès';
                    $typeMessage = 'success';
                    $tournois = TournioDAO::getAllTournois();
                } else {
                    $message = 'Erreur lors de la création';
                    $typeMessage = 'error';
                }
            }
        }
    } elseif ($tab_action === 'matchs') {
        if ($action === 'create') {
            $equipe1 = $_POST['equipe1'] ?? '';
            $equipe2 = $_POST['equipe2'] ?? '';
            if (!empty($equipe1) && !empty($equipe2) && $equipe1 !== $equipe2) {
                // ID_COMPOSER = équipe1, ID_INCLUE = équipe2, tournoi = valeur fictive
                if (MatchDAO::createMatch('TOURNOI_DEFAULT', $equipe1, $equipe2, 0, 0)) {
                    $message = 'Match créé avec succès';
                    $typeMessage = 'success';
                    $matchs = MatchDAO::getAllMatchs();
                } else {
                    $message = 'Erreur lors de la création du match';
                    $typeMessage = 'error';
                }
            } else {
                $message = 'Veuillez sélectionner deux équipes différentes';
                $typeMessage = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aux Claviers Citoyens - Gestion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @keyframes hexagon-float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }

        @keyframes glow-pulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.8; }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #000814;
            background-attachment: fixed;
            min-height: 100vh;
            color: #fff;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 10% 20%, rgba(0, 150, 220, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 90% 80%, rgba(220, 0, 180, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 50% 50%, rgba(50, 100, 180, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(45deg, rgba(0, 200, 255, 0.03) 1px, transparent 1px),
                linear-gradient(-45deg, rgba(200, 0, 255, 0.03) 1px, transparent 1px);
            background-size: 100px 100px;
            pointer-events: none;
            z-index: 0;
            animation: glow-pulse 4s ease-in-out infinite;
        }

        body > * {
            position: relative;
            z-index: 1;
        }

        .header {
            background: rgba(10, 14, 39, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0, 150, 200, 0.1);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: #b0c4d9;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .logo:hover {
            color: #fff;
        }

        .tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .tab-link {
            padding: 15px 25px;
            text-decoration: none;
            color: #b0c4d9;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            cursor: pointer;
        }

        .tab-link:hover {
            color: #fff;
            background: rgba(90, 124, 138, 0.1);
        }

        .tab-link.active {
            color: #fff;
            border-bottom-color: #5a7c8a;
            background: rgba(90, 124, 138, 0.15);
        }

        .wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .banner {
            width: 100vw;
            margin-left: calc(-50vw + 50%);
            height: 450px;
            background: linear-gradient(90deg, rgba(255, 46, 99, 0.3) 0%, rgba(217, 70, 239, 0.3) 50%, rgba(59, 130, 246, 0.3) 100%), 
                        url('image/lol.jpg') center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 50px;
            box-shadow: 0 20px 60px rgba(255, 46, 99, 0.4);
        }

        .banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(90deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.2) 50%, rgba(0, 0, 0, 0.4) 100%),
                radial-gradient(ellipse at 15% 50%, rgba(255, 200, 100, 0.2) 0%, transparent 35%),
                radial-gradient(ellipse at 85% 50%, rgba(200, 100, 255, 0.2) 0%, transparent 35%);
            pointer-events: none;
            animation: banner-glow 4s ease-in-out infinite;
            z-index: 1;
        }

        .banner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: banner-slide 15s linear infinite;
            opacity: 0.5;
            z-index: 1;
        }

        @keyframes banner-glow {
            0%, 100% { 
                filter: brightness(1);
                text-shadow: 0 0 30px rgba(255, 46, 99, 0.6);
            }
            50% { 
                filter: brightness(1.1);
                text-shadow: 0 0 50px rgba(217, 70, 239, 0.8);
            }
        }

        @keyframes banner-slide {
            0% { background-position: 0 0; }
            100% { background-position: 80px 80px; }
        }

        .banner-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            text-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.8),
                0 0 30px rgba(255, 46, 99, 0.5);
        }

        .banner-content h1 {
            font-size: 4.5em;
            font-weight: 900;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-shadow: 
                0 6px 30px rgba(0, 0, 0, 0.9),
                0 0 50px rgba(217, 70, 239, 0.6),
                0 0 80px rgba(255, 46, 99, 0.4);
            animation: banner-text-glow 3s ease-in-out infinite;
        }

        @keyframes banner-text-glow {
            0%, 100% { 
                text-shadow: 
                    0 6px 30px rgba(0, 0, 0, 0.9),
                    0 0 50px rgba(217, 70, 239, 0.6),
                    0 0 80px rgba(255, 46, 99, 0.4);
            }
            50% { 
                text-shadow: 
                    0 6px 30px rgba(0, 0, 0, 0.9),
                    0 0 70px rgba(217, 70, 239, 0.8),
                    0 0 100px rgba(255, 46, 99, 0.6);
            }
        }

        .banner-content p {
            font-size: 1.5em;
            opacity: 0.98;
            max-width: 700px;
            font-weight: 500;
            text-shadow: 
                0 3px 15px rgba(0, 0, 0, 0.7),
                0 0 20px rgba(100, 150, 255, 0.3);
        }

        .page-title {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: #fff;
        }

        .page-subtitle {
            font-size: 1em;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 30px;
        }

        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .message.show {
            display: block;
        }

        .message.success {
            background-color: rgba(90, 124, 138, 0.2);
            color: #b0c4d9;
        }

        .message.error {
            background-color: rgba(231, 76, 60, 0.2);
            color: #ff6b6b;
        }

        .form-section {
            background: rgba(20, 25, 55, 0.5);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .form-section h2 {
            margin-bottom: 20px;
            font-size: 1.5em;
            color: #fff;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #fff;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 1em;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            transition: all 0.3s;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5a7c8a;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 15px rgba(90, 124, 138, 0.3);
        }

        .form-group select option {
            background: #0a0e27;
            color: #fff;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        button {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #5a7c8a;
            color: white;
        }

        .btn-primary:hover {
            background-color: #4a6a78;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            padding: 8px 15px;
            font-size: 0.9em;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .btn-secondary {
            background-color: #7f8c8d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #6c7a7f;
        }

        .table-container {
            background: rgba(20, 25, 55, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: transparent;
        }

        thead {
            background: rgba(90, 124, 138, 0.1);
            border-bottom: 2px solid rgba(90, 124, 138, 0.3);
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #b0c4d9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        tbody tr:hover {
            background: rgba(90, 124, 138, 0.05);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .tournaments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .tournament-card {
            background: rgba(20, 25, 55, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }

        .tournament-card:hover {
            border-color: rgba(217, 70, 239, 0.5);
            box-shadow: 0 0 30px rgba(217, 70, 239, 0.2);
            transform: translateY(-5px);
        }

        .tournament-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            position: relative;
        }

        .tournament-info {
            padding: 20px;
        }

        .tournament-info h3 {
            font-size: 1.3em;
            margin-bottom: 8px;
            color: #fff;
        }

        .tournament-info p {
            color: #b0c4d9;
            font-size: 0.95em;
            margin-bottom: 10px;
        }

        .tournament-status {
            display: inline-block;
            background: rgba(217, 70, 239, 0.2);
            color: #d946ef;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }

        code {
            background: rgba(0, 0, 0, 0.3);
            padding: 4px 8px;
            border-radius: 4px;
            color: #b0c4d9;
            font-family: 'Courier New', monospace;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
        }

        .modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: linear-gradient(135deg, rgba(15, 20, 45, 0.95) 0%, rgba(20, 25, 55, 0.95) 100%);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            width: 90%;
            max-width: 600px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modal-slide 0.3s ease-out;
        }

        @keyframes modal-slide {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid rgba(217, 70, 239, 0.3);
            padding-bottom: 15px;
        }

        .modal-header h2 {
            font-size: 2em;
            color: #fff;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            color: #b0c4d9;
            font-size: 2em;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: #d946ef;
            transform: rotate(90deg);
        }

        .tournament-detail-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid rgba(217, 70, 239, 0.3);
        }

        .tournament-details {
            display: grid;
            gap: 20px;
        }

        .detail-row {
            background: rgba(90, 124, 138, 0.1);
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #d946ef;
        }

        .detail-label {
            font-size: 0.9em;
            color: #b0c4d9;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .detail-value {
            font-size: 1.1em;
            color: #fff;
        }

        .modal-footer {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .tabs {
                overflow-x: auto;
            }

            .tab-link {
                padding: 12px 15px;
                font-size: 0.9em;
                white-space: nowrap;
            }

            .page-title {
                font-size: 1.8em;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- HEADER / NAVIGATION -->
    <div class="header">
        <div class="header-content">
            <a href="dashboard.php" class="logo">
                <svg viewBox="0 0 100 100" width="40" height="40" style="filter: drop-shadow(0 0 10px rgba(217, 70, 239, 0.6));">
                    <!-- Hexagone extérieur -->
                    <polygon points="50,10 90,35 90,85 50,110 10,85 10,35" 
                             fill="none" stroke="#d946ef" stroke-width="2"/>
                    
                    <!-- Hexagone intérieur -->
                    <polygon points="50,25 80,45 80,80 50,100 20,80 20,45" 
                             fill="none" stroke="#a78bfa" stroke-width="1.5"/>
                    
                    <!-- Symbole clavier -->
                    <rect x="35" y="40" width="8" height="8" fill="#d946ef" rx="1"/>
                    <rect x="46" y="40" width="8" height="8" fill="#a78bfa" rx="1"/>
                    <rect x="57" y="40" width="8" height="8" fill="#d946ef" rx="1"/>
                    
                    <rect x="35" y="52" width="8" height="8" fill="#a78bfa" rx="1"/>
                    <rect x="46" y="52" width="8" height="8" fill="#d946ef" rx="1"/>
                    <rect x="57" y="52" width="8" height="8" fill="#a78bfa" rx="1"/>
                    
                    <rect x="35" y="64" width="8" height="8" fill="#d946ef" rx="1"/>
                    <rect x="46" y="64" width="8" height="8" fill="#a78bfa" rx="1"/>
                    <rect x="57" y="64" width="8" height="8" fill="#d946ef" rx="1"/>
                    
                    <!-- Glow effects -->
                    <circle cx="50" cy="50" r="30" fill="none" stroke="#d946ef" stroke-width="0.5" opacity="0.3"/>
                </svg>
                Aux Claviers Citoyens
            </a>
        </div>
        <div class="tabs">
            <a href="?tab=membres" class="tab-link <?php echo $tab === 'membres' ? 'active' : ''; ?>">Membres</a>
            <a href="?tab=equipes" class="tab-link <?php echo $tab === 'equipes' ? 'active' : ''; ?>">Équipes</a>
            <a href="?tab=matchs" class="tab-link <?php echo $tab === 'matchs' ? 'active' : ''; ?>">Matchs</a>
            <a href="?tab=tournois" class="tab-link <?php echo $tab === 'tournois' ? 'active' : ''; ?>">Tournois</a>
        </div>
    </div>

    <div class="banner">
        <div class="banner-content">
            <h1>Aux Claviers Citoyens</h1>
            <p>Plateforme de gestion des équipes et tournois esports</p>
        </div>
    </div>

    <div class="wrapper">
        <?php if (!empty($message)): ?>
            <div class="message show <?php echo $typeMessage; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- ONGLET MEMBRES -->
        <div class="tab-content <?php echo $tab === 'membres' ? 'active' : ''; ?>">
            <h1 class="page-title">Gestion des Membres</h1>
            <p class="page-subtitle">Gérez tous les membres du projet</p>

            <div class="form-section">
                <h2>Ajouter un nouveau membre</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="tab" value="membres">
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="pseudo">Pseudo</label>
                            <input type="text" id="pseudo" name="pseudo" placeholder="Ex: JohnDoe" required>
                        </div>
                        <div class="form-group">
                            <label for="id_rel_3">Équipe</label>
                            <select id="id_rel_3" name="id_rel_3" required>
                                <option value="">-- Sélectionner une équipe --</option>
                                <?php foreach ($equipes as $equipe): ?>
                                    <option value="<?php echo htmlspecialchars($equipe['ID']); ?>">
                                        <?php echo htmlspecialchars($equipe['NOM'] ?? $equipe['ID']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-primary">Créer le membre</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <?php if (empty($membres)): ?>
                    <div class="empty-state">
                        <p>Aucun membre trouvé</p>
                        <small>Créez le premier membre avec le formulaire ci-dessus</small>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pseudo</th>
                                <th>Équipe</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($membres as $membre): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars(substr($membre['ID'], 0, 16)); ?></code></td>
                                    <td><?php echo htmlspecialchars($membre['PSEUDO']); ?></td>
                                    <td><?php echo htmlspecialchars($membre['ID_REL_3']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="tab" value="membres">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($membre['ID']); ?>">
                                                <button type="submit" class="btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- ONGLET ÉQUIPES -->
        <div class="tab-content <?php echo $tab === 'equipes' ? 'active' : ''; ?>">
            <h1 class="page-title">Gestion des Équipes</h1>
            <p class="page-subtitle">Gérez les équipes du projet</p>

            <div class="form-section">
                <h2>Créer une nouvelle équipe</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="tab" value="equipes">
                    <div class="form-group">
                        <label for="nom_equipe">Nom de l'équipe</label>
                        <input type="text" id="nom_equipe" name="nom" placeholder="Ex: Les Pros" required>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-primary">Créer l'équipe</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <?php if (empty($equipes)): ?>
                    <div class="empty-state">
                        <p>Aucune équipe trouvée</p>
                        <small>Créez la première équipe avec le formulaire ci-dessus</small>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Membres</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($equipes as $equipe): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars(substr($equipe['ID'], 0, 16)); ?></code></td>
                                    <td><?php echo htmlspecialchars($equipe['NOM'] ?? 'Sans nom'); ?></td>
                                    <td><?php echo count(array_filter($membres, fn($m) => $m['ID_REL_3'] === $equipe['ID'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette équipe ?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="tab" value="equipes">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($equipe['ID']); ?>">
                                                <button type="submit" class="btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- ONGLET MATCHS -->
        <div class="tab-content <?php echo $tab === 'matchs' ? 'active' : ''; ?>">
            <h1 class="page-title">Gestion des Matchs</h1>
            <p class="page-subtitle">Gérez les matchs du projet</p>

            <div class="form-section">
                <h2>Créer un nouveau match</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="tab" value="matchs">
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Équipe 1</label>
                            <select name="equipe1" required>
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($equipes as $equipe): ?>
                                    <option value="<?php echo htmlspecialchars($equipe['ID']); ?>">
                                        <?php echo htmlspecialchars($equipe['NOM']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Équipe 2</label>
                            <select name="equipe2" required>
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($equipes as $equipe): ?>
                                    <option value="<?php echo htmlspecialchars($equipe['ID']); ?>">
                                        <?php echo htmlspecialchars($equipe['NOM']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-primary">Créer le match</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <?php if (empty($matchs)): ?>
                    <div class="empty-state">
                        <p>Aucun match trouvé</p>
                        <small>Créez le premier match avec le formulaire ci-dessus</small>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Équipe 1</th>
                                <th>Score</th>
                                <th>Équipe 2</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matchs as $match): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars(substr($match['ID'] ?? '', 0, 16)); ?></code></td>
                                    <td><?php echo htmlspecialchars($match['ID_COMPOSER'] ?? 'N/A'); ?></td>
                                    <td style="text-align: center; font-weight: bold; font-size: 1.1em;">
                                        <span style="background: rgba(217, 70, 239, 0.2); padding: 4px 12px; border-radius: 4px;">
                                            <?php echo htmlspecialchars($match['SCOREEQ1'] ?? '0'); ?> - <?php echo htmlspecialchars($match['SCOREEQ2'] ?? '0'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($match['ID_INCLUE'] ?? 'N/A'); ?></td>
                                    <td>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce match ?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="tab" value="matchs">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($match['ID']); ?>">
                                            <button type="submit" class="btn-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- ONGLET TOURNOIS -->
        <div class="tab-content <?php echo $tab === 'tournois' ? 'active' : ''; ?>">
            <h1 class="page-title">Gestion des Tournois</h1>
            <p class="page-subtitle">Gérez les tournois du projet</p>

            <div class="form-section">
                <h2>Créer un nouveau tournoi</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="tab" value="tournois">
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="nom_tournoi">Nom du tournoi</label>
                            <input type="text" id="nom_tournoi" name="nom" placeholder="Ex: Tournoi Fortnite 2025" required>
                        </div>
                        <div class="form-group">
                            <label for="date_tournoi">Date</label>
                            <input type="date" id="date_tournoi" name="date" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="desc_tournoi">Description</label>
                        <textarea id="desc_tournoi" name="description" placeholder="Décrivez le tournoi..." rows="4"></textarea>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-primary">Créer le tournoi</button>
                    </div>
                </form>
            </div>

            <?php if (!empty($tournois)): ?>
                <div class="tournaments-grid">
                    <?php 
                    $images = [
                        'Fortnite' => 'fortnite.jpg',
                        'Rocket League' => 'rocketL.jfif',
                        'League of Legends' => 'lolTournois.jfif',
                        'LoL' => 'lolTournois.jfif',
                        'LOL' => 'lolTournois.jfif',
                        'lol' => 'lolTournois.jfif'
                    ];
                    
                    foreach ($tournois as $tournoi): 
                        $nomTournoi = htmlspecialchars($tournoi['NOM'] ?? 'N/A');
                        $image = 'lol.jpg';
                        
                        foreach ($images as $key => $imagePath) {
                            if (stripos($nomTournoi, $key) !== false) {
                                $image = $imagePath;
                                break;
                            }
                        }
                    ?>
                        <div class="tournament-card" onclick="openTournamentModal('<?php echo htmlspecialchars($nomTournoi); ?>', '<?php echo htmlspecialchars($tournoi['NOMJEU'] ?? 'N/A'); ?>', '<?php echo htmlspecialchars($tournoi['STATUTS'] ?? 'Créé'); ?>', '<?php echo $image; ?>', '<?php echo htmlspecialchars(substr($tournoi['ID'] ?? '', 0, 16)); ?>')">
                            <img src="image/<?php echo $image; ?>" alt="<?php echo $nomTournoi; ?>" class="tournament-image">
                            <div class="tournament-info">
                                <h3><?php echo $nomTournoi; ?></h3>
                                <p><?php echo htmlspecialchars($tournoi['NOMJEU'] ?? 'Jeu'); ?></p>
                                <span class="tournament-status"><?php echo htmlspecialchars($tournoi['STATUTS'] ?? 'Créé'); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Aucun tournoi trouvé</p>
                    <small>Créez le premier tournoi avec le formulaire ci-dessus</small>
                </div>
            <?php endif; ?>

            <div class="table-container" style="margin-top: 30px;">
                <?php if (!empty($tournois)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Jeu</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tournois as $tournoi): ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars(substr($tournoi['ID'] ?? '', 0, 16)); ?></code></td>
                                    <td><?php echo htmlspecialchars($tournoi['NOM'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($tournoi['NOMJEU'] ?? 'N/A'); ?></td>
                                    <td><span style="background: rgba(90, 124, 138, 0.3); padding: 4px 12px; border-radius: 4px;"><?php echo htmlspecialchars($tournoi['STATUTS'] ?? 'Créé'); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Masquer le message après 5 secondes
        const messageElement = document.querySelector('.message');
        if (messageElement && messageElement.classList.contains('show')) {
            setTimeout(() => {
                messageElement.style.transition = 'opacity 0.3s';
                messageElement.style.opacity = '0';
                setTimeout(() => {
                    messageElement.classList.remove('show');
                    messageElement.style.opacity = '1';
                }, 300);
            }, 5000);
        }

        // Modal des tournois
        function openTournamentModal(nom, jeu, statut, image, id) {
            const modal = document.getElementById('tournamentModal');
            document.getElementById('tournamentName').textContent = nom;
            document.getElementById('tournamentImage').src = 'image/' + image;
            document.getElementById('tournamentGame').textContent = jeu;
            document.getElementById('tournamentStatus').textContent = statut;
            document.getElementById('tournamentId').textContent = id;
            modal.classList.add('show');
        }

        function closeTournamentModal() {
            document.getElementById('tournamentModal').classList.remove('show');
        }

        // Fermer le modal en cliquant en dehors
        document.getElementById('tournamentModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeTournamentModal();
            }
        });
    </script>

    <!-- Modal Tournoi -->
    <div id="tournamentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="tournamentName">Tournoi</h2>
                <button class="modal-close" onclick="closeTournamentModal()">×</button>
            </div>
            <img id="tournamentImage" src="" alt="Tournoi" class="tournament-detail-image">
            <div class="tournament-details">
                <div class="detail-row">
                    <div class="detail-label">Jeu</div>
                    <div class="detail-value" id="tournamentGame">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Statut</div>
                    <div class="detail-value" id="tournamentStatus">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">ID du tournoi</div>
                    <div class="detail-value"><code id="tournamentId">-</code></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeTournamentModal()">Fermer</button>
            </div>
        </div>
    </div>
</body>
</html>
