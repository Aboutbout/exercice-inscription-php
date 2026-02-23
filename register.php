<?php
// Fichier : register.php

// 1. On inclut notre service
require_once 'PasswordService.php';

$message = ''; // Variable pour afficher un message de succès ou d'erreur à l'utilisateur

// 2. Vérification si le formulaire a été soumis (Méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 3. Utilisation du service pour vérifier le mot de passe
    $passwordService = new PasswordService();

    if (!$passwordService->isValidCnil($password)) {
        $message = " Erreur : Le mot de passe doit contenir au moins 12 caractères, dont une majuscule, une minuscule, un chiffre et un caractère spécial.";
    } else {
        // 4. Connexion à la base de données (à adapter avec vos identifiants locaux)
        try {
            // Remplacez 'nom_de_la_base', 'root' et '' par vos vrais identifiants MySQL
            $pdo = new PDO('mysql:host=localhost;dbname=test_php;charset=utf8', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 5. Vérifier si l'utilisateur existe déjà
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->rowCount() > 0) {
                $message = " Erreur : Cet e-mail est déjà utilisé.";
            } else {
                // 6. Hasher le mot de passe (Sécurité vitale !)
                $hash = password_hash($password, PASSWORD_BCRYPT);
                
                // 7. Insérer le nouvel utilisateur
                $insert = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
                $insert->execute([$nom, $prenom, $email, $hash]); 
                
                $message = " Succès : Votre compte a été créé avec succès !";
            }
        } catch (PDOException $e) {
            $message = " Erreur de base de données : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte</title>
</head>
<body>
    <h2>Inscription</h2>
    
    <?php if (!empty($message)): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
        </div>
        <div>
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>
        <div>
            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>
        <br>
        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>