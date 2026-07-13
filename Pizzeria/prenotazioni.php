<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "database.php";

$msg_errore_login = "";
$msg_registrazione = "";
$msg_prenotazione = "";

// 1. GESTIONE REGISTRAZIONE INTEGRATA
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['azione_registrati'])) {
    $nome = $_POST["reg_nome"];
    $email = $_POST["reg_email"];
    $telefono = $_POST["reg_telefono"];
    $password = password_hash($_POST["reg_password"], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM utenti WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $msg_registrazione = "❌ Email già registrata.";
    } else {
        $stmt = $conn->prepare("INSERT INTO utenti (nome, email, telefono, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $email, $telefono, $password);
        if ($stmt->execute()) {
            $msg_registrazione = "✔ Registrazione completata! Ora puoi fare il login a sinistra.";
        } else {
            $msg_registrazione = "❌ Errore durante la registrazione.";
        }
        $stmt->close();
    }
    $check->close();
}

// 2. GESTIONE LOGIN INTEGRATO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['azione_accedi'])) {
    $email = $_POST["log_email"];
    $password = $_POST["log_password"];

    $stmt = $conn->prepare("SELECT id, nome, password FROM utenti WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["nome"] = $row["nome"];
            // Ricarica la pagina per mostrare direttamente il form di prenotazione
            header("Location: prenotazioni.php");
            exit;
        } else {
            $msg_errore_login = "❌ Password errata.";
        }
    } else {
        $msg_errore_login = "❌ Utente non trovato.";
    }
    $stmt->close();
}

// 3. GESTIONE INSERIMENTO PRENOTAZIONE
$utente_loggato = isset($_SESSION["user_id"]);
$nome_utente = $email_utente = $telefono_utente = "";

if ($utente_loggato) {
    $user_id = $_SESSION["user_id"];
    $stmt_user = $conn->prepare("SELECT nome, email, telefono FROM utenti WHERE id = ?");
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $res_user = $stmt_user->get_result();
    if ($u_data = $res_user->fetch_assoc()) {
        $nome_utente = $u_data["nome"];
        $email_utente = $u_data["email"];
        $telefono_utente = $u_data["telefono"];
    }
    $stmt_user->close();

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['azione_prenota'])) {
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $telefono = $_POST["telefono"];
        $persone = intval($_POST["persone"]);
        $data_prenotazione = $_POST["data_prenotazione"];
        $ora = $_POST["ora"];
        $messaggio = $_POST["messaggio"];

        $stmt_book = $conn->prepare("INSERT INTO prenotazioni (user_id, nome, email, telefono, persone, data_prenotazione, ora, messaggio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_book->bind_param("isssisss", $user_id, $nome, $email, $telefono, $persone, $data_prenotazione, $ora, $messaggio);
        
        if ($stmt_book->execute()) {
            $msg_prenotazione = "✔ Tavolo prenotato con successo! Ti aspettiamo 🍕";
        } else {
            $msg_prenotazione = "❌ Errore durante la prenotazione.";
        }
        $stmt_book->close();
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prenotazioni - Pazzi per la Pizza</title>
<link rel="stylesheet" href="pizzeria.css">
<link href="https://googleapis.com" rel="stylesheet">
<style>
.booking-page { padding: 120px 10%; text-align: center; }
.booking-page h2 { font-size: 42px; color: #b22222; margin-bottom: 10px; }
.booking-page p { margin-bottom: 40px; color: #333; }

/* Griglia sdoppiata per Login e Registrazione insieme */
.auth-container { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 900px; margin: auto; text-align: left; }
.auth-box { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
.auth-box h3 { color: #b22222; margin-bottom: 20px; font-size: 24px; text-align: center;}

/* Stili moduli e form */
.booking-form { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); text-align: left; }
.form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
.booking-page input, .booking-page textarea { padding: 12px; border-radius: 10px; border: 1px solid #ccc; font-family: Poppins; outline: none; transition: 0.3s; width: 100%; box-sizing: border-box; }
.booking-page input:focus, .booking-page textarea:focus { border-color: #b22222; box-shadow: 0 0 8px rgba(178,34,34,0.2); }
.booking-form textarea { grid-column: span 2; resize: none; height: 100px; }
.booking-page button { padding: 15px; background: #b22222; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: 0.3s; width: 100%; margin-top: 10px; }
.booking-page button:hover { background: #228b22; }

@media(max-width: 768px) {
    .auth-container { grid-template-columns: 1fr; gap: 20px; }
    .form-grid { grid-template-columns: 1fr; }
    .booking-page h2 { font-size: 30px; }
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="booking-page">
    <h2>📅 Prenota un Tavolo</h2>
    <p>Accedi per riservare il tuo tavolo speciale nel nostro locale 🍕</p>

    <?php if (!$utente_loggato): ?>
        <!-- UTENTE NON CONNESSO: Mostra Login e Registrazione affiancati -->
        <div class="auth-container">
            
            <!-- Box Accesso -->
            <div class="auth-box">
                <h3>Accedi</h3>
                <?php if($msg_errore_login): ?><p style="color:red; font-weight:bold;"><?= $msg_errore_login ?></p><?php endif; ?>
                <form method="POST" action="prenotazioni.php">
                    <input type="hidden" name="azione_accedi" value="1">
                    <div style="display:flex; flex-direction:column; gap:15px;">
                        <input type="email" name="log_email" placeholder="Email" required>
                        <input type="password" name="log_password" placeholder="Password" required>
                        <button type="submit">Entra</button>
                        
                        <!-- Unico link pulito situato correttamente dentro la scheda di login -->
                        <a href="recupero_password.php" style="color: #b22222; font-size: 14px; text-decoration: none; text-align: center; margin-top: 5px; font-weight: 500;">Hai dimenticato la password?</a>
                    </div>
                </form>
            </div>

            <!-- Box Registrazione -->
            <div class="auth-box">
                <h3>Registrati</h3>
                <?php if($msg_registrazione): ?><p style="color:#228b22; font-weight:bold;"><?= $msg_registrazione ?></p><?php endif; ?>
                <form method="POST" action="prenotazioni.php">
                    <input type="hidden" name="azione_registrati" value="1">
                    <div style="display:flex; flex-direction:column; gap:15px;">
                        <input type="text" name="reg_nome" placeholder="Nome Completo" required>
                        <input type="email" name="reg_email" placeholder="Email" required>
                        <input type="text" name="reg_telefono" placeholder="Telefono" required>
                        <input type="password" name="reg_password" placeholder="Password" required>
                        <button type="submit" style="background:#228b22;">Crea Account</button>
                    </div>
                </form>
            </div>

        </div>
    <?php else: ?>
        <!-- UTENTE LOGGATO: Mostra direttamente il modulo di prenotazione del tavolo -->
        <h3 style="margin-bottom:20px; color:#228b22;">Benvenuto/a, <?= htmlspecialchars($_SESSION["nome"]) ?>! Puoi compilare la tua richiesta:</h3>
        
        <?php if($msg_prenotazione): ?>
            <p style="font-size: 18px; font-weight: bold; color: #228b22; margin-bottom: 20px;"><?= $msg_prenotazione ?></p>
        <?php endif; ?>

        <form class="booking-form" method="POST" action="prenotazioni.php" autocomplete="off">
            <input type="hidden" name="azione_prenota" value="1">
            <div class="form-grid">
                <input type="text" name="nome" value="<?= htmlspecialchars($nome_utente) ?>" placeholder="Nome e Cognome" required>
                <input type="email" name="email" value="<?= htmlspecialchars($email_utente) ?>" placeholder="Email" required>
                <input type="tel" name="telefono" value="<?= htmlspecialchars($telefono_utente) ?>" placeholder="Telefono" required>

                <input type="number" name="persone" placeholder="Numero persone" min="1" max="20" required>
                <input type="date" name="data_prenotazione" required>
                <input type="time" name="ora" required>
            </div>
            <textarea name="messaggio" placeholder="Richieste speciali o intolleranze (opzionale)" style="margin-top:15px;"></textarea>
            <button type="submit">Conferma Prenotazione</button>
        </form>
    <?php endif; ?>
</section>

<script src="pizzeria.js"></script>
</body>
</html>
