<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contatti - Pazzi per la Pizza</title>

<link rel="stylesheet" href="pizzeria.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
/* ==========================================================================
   CONTENUTO SPECIFICO PAGINA CONTATTI (Gli stili dell'header sono in pizzeria.css)
   ========================================================================== */

.contact-page{
padding:120px 10%;
}

.contact-page h2{
text-align:center;
font-size:40px;
margin-bottom:10px;
color:#b22222;
}

.contact-page p{
text-align:center;
margin-bottom:40px;
}

/* LAYOUT GRID */
.contact-container{
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
}

/* FORM DI CONTATTO */
.contact-form{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
display:flex;
flex-direction:column;
gap:15px;
}

.contact-form input,
.contact-form textarea{
padding:12px;
border-radius:10px;
border:1px solid #ccc;
font-family:Poppins, sans-serif;
outline:none;
}

.contact-form button{
padding:12px;
background:#b22222;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
transition:0.3s;
font-weight:600;
}

.contact-form button:hover{
background:#ffb703;
transform:scale(1.05);
}

.success-msg {
display: none; /* Nasconde il messaggio di successo inizialmente */
color: #228b22;
font-weight: bold;
text-align: center;
margin-top: 10px;
}

/* BOX INFORMAZIONI RISTORANTE */
.contact-info{
background:linear-gradient(135deg,#b22222,#8b1a1a);
padding:25px;
border-radius:15px;
color:white;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
line-height:1.8;
position:relative;
overflow:hidden;
}

/* Effetto decorativo pizza style */
.contact-info::before{
content:"🍕";
position:absolute;
top:-20px;
right:-20px;
font-size:80px;
opacity:0.15;
}

.contact-info h3{
color:#ffd700;
margin-top:10px;
font-size:18px;
}

.contact-info p{
margin-bottom:10px;
font-size:15px;
color: white; /* Forza il colore bianco */
text-align: left; /* Allinea il testo a sinistra nel box */
}

.contact-info h3:first-child{
margin-top:0;
}

.whatsapp-btn{
display:inline-block;
margin-top:15px;
padding:12px 18px;
background:#25D366;
color:white;
text-decoration:none;
border-radius:10px;
font-weight:600;
transition: 0.3s;
}

.whatsapp-btn:hover {
background: #128C7E;
}

/* MAPPA GOOGLE MAPS */
.map{
margin-top:40px;
border-radius:15px;
overflow:hidden;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

/* PULSANTE FLOTTANTE WHATSAPP */
.whatsapp-float{
position:fixed;
bottom:20px;
right:20px;
background:#25D366;
color:white;
font-size:24px;
width:55px;
height:55px;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
text-decoration:none;
box-shadow:0 10px 20px rgba(0,0,0,0.3);
z-index:1000;
transition: 0.3s;
}

.whatsapp-float:hover {
transform: scale(1.1);
}

/* ANIMAZIONE FADE IN */
@keyframes fadeIn{
from{ opacity:0; transform:translateY(20px); }
to{ opacity:1; transform:translateY(0); }
}

.contact-page{
animation:fadeIn 0.8s ease;
}

/* ==========================================================================
   RESPONSIVE EXTRA SPECIFICO PER CONTENUTO
   ========================================================================== */

@media(max-width:768px){
.contact-container{
grid-template-columns:1fr;
gap:25px;
}

.contact-page{
padding:100px 6% 60px;
}

.contact-page h2{
font-size:28px;
}

.contact-page p{
font-size:14px;
padding:0 10px;
}

.contact-form{
padding:15px;
}

.contact-form input,
.contact-form textarea{
font-size:14px;
padding:10px;
}

.contact-form button{
padding:12px;
font-size:14px;
}

.contact-info{
padding:15px;
font-size:14px;
}

.map iframe{
height:250px;
}

.whatsapp-float{
width:50px;
height:50px;
font-size:20px;
bottom:15px;
right:15px;
}
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="contact-page">

<h2 class="fade">📞 Contattaci</h2>
<p class="fade">Siamo sempre pronti a rispondere alle tue richieste 🍕</p>

<div class="contact-container">

<!-- FORM -->
<form class="contact-form fade" id="contactForm">
    <input type="text" placeholder="Il tuo nome" required>
    <input type="email" placeholder="La tua email" required>
    <input type="text" placeholder="Oggetto">

    <textarea rows="6" placeholder="Scrivi il tuo messaggio..." required></textarea>

    <button type="submit">Invia Messaggio</button>

    <p class="success-msg">✔ Messaggio inviato con successo!</p>
</form>

<!-- INFO -->
<div class="contact-info fade">
    <h3>📍 Dove siamo</h3>
    <p>Viale Pio XII, 86, 00033 Cave RM</p>

    <h3>📞 Telefono</h3>
    <p>0699787428</p>

    <h3>✉️ Email</h3>
    <p>info@pazziperlapizza.it</p>

    <a class="whatsapp-btn" href="https://wa.me" target="_blank">
    📲 WhatsApp veloce
    </a>
</div>

</div>

<!-- GOOGLE MAPS -->
<div class="map fade">
    <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2973.4658708343463!2d12.931337976180796!3d41.818265469158234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13257d878c75679f%3A0x5b33ee9e9e5835db!2sPazzi%20per%20la%20pizza!5e0!3m2!1sit!2sit!4v1782468236330!5m2!1sit!2sit"
    width="100%" 
    height="400" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy">
    </iframe>
</div>

</section>

<!-- WHATSAPP FLOAT -->
<a class="whatsapp-float" href="https://wa.me" target="_blank">
💬
</a>

<script src="pizzeria.js"></script>

<footer>
<p>© 2026 Pazzi per la Pizza</p>
</footer>

</body>
</html>
