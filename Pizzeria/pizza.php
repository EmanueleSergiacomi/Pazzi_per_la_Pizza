<?php

$footer = "© " . date("Y") . " Pazzi per la Pizza - Tutti i diritti riservati.";
?>
<!DOCTYPE html>
<html lang="it">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pazzi per la Pizza</title>

<link rel="stylesheet" href="pizzeria.css">


<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body>

<?php include 'header.php'; ?>

<section class="hero" id="home">

<div class="hero-text">

<h2 style="color: white; text-shadow: -2px -2px 0 #000, 2px -2px 0 #000, -2px 2px 0 #000, 2px 2px 0 #000, 0px 2px 5px rgba(0,0,0,0.5);">La vera pizza italiana</h2>

<p >Impasto a lunga lievitazione, ingredienti freschi e tanta passione.</p>

<!-- Il pulsante ora rimanda direttamente alla pagina di prenotazione ufficiale -->
<a href="prenotazioni.php" class="btn">Prenota Ora</a>

</div>

</section>

<section id="menu">

<h2 style="color: white; text-shadow: -2px -2px 0 #000, 2px -2px 0 #000, -2px 2px 0 #000, 2px 2px 0 #000, 0px 2px 5px rgba(0,0,0,0.5);">Il Nostro Menu</h2>

<div class="cards">

<div class="card">

<img src="pizze/pizza_margherita.jpg">

<h3>Margherita</h3>

<p>Pomodoro, mozzarella, basilico.</p>

<span>€7</span>

</div>

<div class="card">

<img src="pizze/pizza_diavola.jpg">

<h3>Diavola</h3>

<p>Salame piccante e mozzarella.</p>

<span>€9</span>

</div>

<div class="card">

<img src="pizze/pizza_quattro-formaggi.jpg">

<h3>Quattro Formaggi</h3>

<p>Mozzarella, gorgonzola, fontina, parmigiano.</p>

<span>€10</span>

</div>

</div>

</section>

<section id="gallery">

<h2 style="color: white; text-shadow: -2px -2px 0 #000, 2px -2px 0 #000, -2px 2px 0 #000, 2px 2px 0 #000, 0px 2px 5px rgba(0,0,0,0.5);">Galleria</h2>

<div class="gallery">

<img src="pizze/forno.jpg">

<img src="pizze/pizzeria.jpg">

<img src="pizze/pazzi per la pizza locale.jpg">

<img src="pizze/pizza_vegetariana.jpg">

</div>

</section>

<!-- SEZIONE PRENOTAZIONE AGGIORNATA CON INVITO ALL'AZIONE -->
<section id="booking" style="text-align: center; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 15px; max-width: 800px; margin: 40px auto; padding: 50px 30px;">

<h2 style="color: #b22222; margin-bottom: 15px;">🍕 Vuoi assicurarti un tavolo?</h2>
<p style="color: #333; font-size: 18px; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
    Accedi alla nostra area riservata per scegliere la data, l'orario e il numero di persone in totale autonomia e ricevere la conferma immediata.
</p>

<a href="prenotazioni.php" class="btn" style="display: inline-block; background: #b22222; padding: 15px 40px; font-size: 18px; font-weight: 600;">
    Assicurati un Posto 📅
</a>

</section>

<section id="contact">

<h2 style="color: white; text-shadow: -2px -2px 0 #000, 2px -2px 0 #000, -2px 2px 0 #000, 2px 2px 0 #000, 0px 2px 5px rgba(0,0,0,0.5);">Contatti</h2>

<p>📍 Via Roma 123</p>

<p>📞 0123 456789</p>

<p>✉️ info@pazziperlapizza.it</p>

</section>

<script src="pizzeria.js"></script>

<footer>
    <p><?php echo $footer; ?></p>
</footer>


</body>
</html>
