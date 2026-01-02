<?php
session_start();
include "../connDB.php";
$message = "";
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM developpeurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_OBJ);
    if ($user) {
        if ($password == $user->mot_de_passe) {
            $_SESSION['conn'] = true;
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->nom;
            header("Location: ../index.php");
            exit;
        } else {
            $message = "Mot de passe incorrect";
        }
    } else {
        $message = "Email non trouve";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>Connexion</h2>
<?php if($message): ?>
<p><?= $message ?></p>
<?php endif; ?>
<form method="post">
<label>Email</label>
<input type="email" name="email" required><br><br>

<label>Mot de passe</label>
<input type="password" name="password" required><br><br>

<input type="submit" name="login" value="Se connecter">
</form>
</div>
</body>
</html>
