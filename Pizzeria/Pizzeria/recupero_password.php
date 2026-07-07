<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "database.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    // Cifra la nuova password nello stesso identico modo della registrazione
    $nuova_password = password_hash($_POST["nuova_password"], PASSWORD_DEFAULT);

    // Verifica se l'utente esiste
    $check = $conn->prepare("SELECT id FROM utenti WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Aggiorna la vecchia password con quella nuova cifrata
        $stmt = $conn->prepare("UPDATE utenti SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $nuova_password, $email);
        
        if ($stmt->execute()) {
            $message = "✔ Password aggiornata con successo! Ora puoi tornare a fare il login.";
        } else {
            $message = "❌ Errore durante il cambio password.";
        }
        $stmt->close();
    } else {
        $message = "❌ Questa email non è registrata nel sistema.";
    }
    $check->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recupero Password - Pazzi per la Pizza</title>
<link rel="stylesheet" href="pizzeria.css">
<link href="https://googleapis.com" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<section style="padding: 140px 10% 80px 10%; text-align: center;">
    <h2 style="font-size: 36px; color: #b22222; margin-bottom: 10px;">🔐 Recupero Password</h2>
    <p style="margin-bottom: 30px; color: #333;">Inserisci la tua email e la nuova password che vuoi utilizzare.</p>

    <?php if($message): ?>
        <p style="font-weight: bold; color: #b22222; margin-bottom: 20px; font-size: 16px;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="display: flex; flex-direction: column; gap: 15px; max-width: 400px; margin: auto; text-align: left;">
        <input type="email" name="email" placeholder="La tua Email" style="padding: 12px; border-radius: 10px; border: 1px solid #ccc; width: 100%; box-sizing: border-box;" required>
        <input type="password" name="nuova_password" placeholder="Scegli una Nuova Password" style="padding: 12px; border-radius: 10px; border: 1px solid #ccc; width: 100%; box-sizing: border-box;" required>
        
        <button type="submit" style="padding: 15px; background: #b22222; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.3s;">Aggiorna Password</button>
        <a href="prenotazioni.php" style="text-align: center; color: #666; font-size: 14px; text-decoration: none; margin-top: 10px;">Torna alle prenotazioni</a>
    </form>
</section>

<script src="pizzeria.js"></script>
</body>
</html>
