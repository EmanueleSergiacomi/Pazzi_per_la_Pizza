<!--PPUOI CANCELLARE FILE LOGIN E REGISTRAZIONE
-->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "database.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, nome, password FROM utenti WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){

        if(password_verify($password, $row["password"])){

            // SALVA SESSIONE
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["nome"] = $row["nome"];

            // REDIRECT
            header("Location: prenotazioni.php");
            exit;

        } else {
            $error = "❌ Password errata";
        }

    } else {
        $error = "❌ Utente non trovato";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Pazzi per la Pizza</title>
<link rel="stylesheet" href="pizzeria.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section style="padding:120px 10%; text-align:center;">
    <h2>Login</h2>

    <?php if($error): ?>
    <p style="color:red; font-weight:bold; margin-bottom: 20px;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" style="max-width:400px; margin:auto; display:flex; flex-direction:column; gap:15px;">
        <input type="email" name="email" placeholder="Email" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>
        <input type="password" name="password" placeholder="Password" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>

        <button type="submit" style="padding:12px; background:#b22222; color:white; border:none; border-radius:10px; cursor:pointer; font-weight:600;">
        Accedi
        </button>
    </form>
</section>

</body>
</html>
