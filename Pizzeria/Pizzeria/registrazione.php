<!--PPUOI CANCELLARE FILE LOGIN E REGISTRAZIONE
AVENDO SPOSTATO TUTTO SU PRENOTAZIONE CHE FUNGE 
ANCHE DA REGISTRAZIONE E LOGIN
-->
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "database.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // controllo email esistente
    $check = $conn->prepare("SELECT id FROM utenti WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $message = "❌ Email già registrata";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO utenti (nome, email, telefono, password)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("ssss", $nome, $email, $telefono, $password);

        if($stmt->execute()){
            $message = "✔ Registrazione completata! Ora puoi fare login";
        } else {
            $message = "❌ Errore durante la registrazione";
        }

        $stmt->close();
    }

    $check->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrazione - Pazzi per la Pizza</title>
<link rel="stylesheet" href="pizzeria.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section style="padding:120px 10%; text-align:center;">
    <h2>Registrati</h2>

    <?php if($message): ?>
    <p style="margin-bottom: 20px; font-weight: bold; color: #b22222;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="display:flex; flex-direction:column; gap:15px; max-width:300px; margin:auto;">
        <input type="text" name="nome" placeholder="Nome" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>
        <input type="email" name="email" placeholder="Email" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>
        <input type="text" name="telefono" placeholder="Telefono" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>
        <input type="password" name="password" placeholder="Password" style="padding:12px; border-radius:10px; border:1px solid #ccc;" required>

        <button type="submit" style="padding:15px; background:#228b22; color:white; border:none; border-radius:10px; cursor:pointer; font-weight:600;">Registrati</button>
    </form>
</section>

</body>
</html>
