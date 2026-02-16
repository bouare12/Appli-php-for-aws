<?php
require_once 'config/Database.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user->nom = $_POST['nom'];
    $user->email = $_POST['email'];
    $user->create();
}

$stmt = $user->getAll();
?>
<!DOCTYPE html>
<html>
<head><title>Mon App</title></head>
<body>
    <h1>Ajouter un utilisateur</h1>
    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Ajouter</button>
    </form>
    <h2>Liste des utilisateurs</h2>
    <ul>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <li><?php echo $row['nom'] . ' - ' . $row['email']; ?></li>
    <?php } ?>
    </ul>
</body>
</html>
