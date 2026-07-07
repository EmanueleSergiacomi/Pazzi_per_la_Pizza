<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Galleria - Pazzi per la Pizza</title>

<link rel="stylesheet" href="pizzeria.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<style>
/* =========================
   GALLERIA PAGE
========================= */

.gallery-page{
padding:120px 10%;
text-align:center;
}

.gallery-page h2{
font-size:40px;
color:#b22222;
margin-bottom:10px;
}

.gallery-page p{
margin-bottom:40px;
color:#333;
}

/* GRID */
.gallery-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
}

/* IMMAGINI */
.gallery-grid img{
width:100%;
height:250px;
object-fit:cover;
border-radius:15px;
transition:0.3s;
box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.gallery-grid img{
width:100%;
height:250px;
object-fit:cover;
border-radius:15px;
transition:0.4s ease;
box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.gallery-grid img:hover{
transform:scale(1.1) rotate(5deg);
filter:brightness(1.1);
box-shadow:0 15px 30px rgba(0,0,0,0.25);
}


/* RESPONSIVE EXTRA */
@media(max-width:768px){

.gallery-page h2{
font-size:28px;
}

.gallery-grid img{
height:200px;
}

}



</style>
<body>

<?php include 'header.php'; ?>

<section class="gallery-page">

<h2>📸 La nostra Galleria</h2>
<p>Le nostre pizze e il nostro locale 🍕</p>

<div class="gallery-grid">

<img src="pizze/forno.jpg">
<img src="pizze/pazzi per la pizza locale.jpg">
<img src="pizze/pizza_margherita.jpg">
<img src="pizze/pizzeria.jpg">
<img src="pizze/pizza_quattro-formaggi.jpg">
<img src="pizze/pizza_vegetariana.jpg">

</div>

</section>

<script src="pizzeria.js"></script>

</body>
</html>