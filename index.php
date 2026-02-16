<?php
require_once 'config/Database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    die("Erreur: Impossible de se connecter à la base de données");
}

$user = new User($db);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom']) && isset($_POST['email'])) {
    $user->nom = htmlspecialchars($_POST['nom']);
    $user->email = htmlspecialchars($_POST['email']);
    
    if ($user->create()) {
        $message = "Utilisateur ajouté avec succès!";
    } else {
        $message = "Erreur lors de l'ajout de l'utilisateur.";
    }
}

// Récupération des utilisateurs
$stmt = $user->getAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Application PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        form {
            margin-bottom: 30px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .user-list {
            list-style: none;
            padding: 0;
        }
        .user-list li {
            background: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
            border-left: 4px solid #4CAF50;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Mon Application PHP - AWS</h1>
        
        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <h2>Ajouter un utilisateur</h2>
        <form method="POST" action="">
            <input type="text" name="nom" placeholder="Nom complet" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Ajouter</button>
        </form>
        
        <h2>Liste des utilisateurs</h2>
        <ul class="user-list">
        <?php 
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
        ?>
            <li>
                <strong><?php echo htmlspecialchars($row['nom']); ?></strong><br>
                📧 <?php echo htmlspecialchars($row['email']); ?><br>
                <small>Ajouté le: <?php echo $row['created_at']; ?></small>
            </li>
        <?php 
            }
        } else {
            echo "<li>Aucun utilisateur pour le moment.</li>";
        }
        ?>
        </ul>
    </div>
</body>
</html>
