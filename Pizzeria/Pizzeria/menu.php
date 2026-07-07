<?php
// 1. Connessione al database di XAMPP
$host = "localhost";
$username = "root";
$password = "";
$dbname = "pizzeria";

$conn = new mysqli($host, $username, $password, $dbname);

// Controlla se ci sono errori di connessione
if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

// Funzione per stampare le categorie usando la tua struttura grafica originale
function mostraCategoriaRistorante($connessione, $nome_categoria) {
    // Cerchiamo nel database i piatti di una specifica categoria
    $sql = "SELECT * FROM menu_ristorante WHERE categoria = '$nome_categoria'";
    $risultato = $connessione->query($sql);

    // Se ci sono piatti in questa categoria, stampiamo il titolo e la griglia
    if ($risultato && $risultato->num_rows > 0) {
        echo "<h2 style='margin-top: 60px; font-size: 34px;'> " . $nome_categoria . "</h2>";
        echo "<div class='menu-grid' style='margin-bottom: 50px;'>";

        while($piatto = $risultato->fetch_assoc()) {
            ?>
            <div class="pizza-card">
                <!-- Percorso corretto senza lo slash iniziale -->
                <img src="pizze/<?php echo $piatto['foto']; ?>" alt="<?php echo $piatto['nome']; ?>">
                <h3><?php echo $piatto['nome']; ?></h3>
                <p><?php echo $piatto['ingredienti']; ?></p>
                <!-- Formatta il prezzo con la virgola (es. € 10,00) -->
                <span>€ <?php echo number_format($piatto['prezzo'], 2, ',', '.'); ?></span>
            </div>
            <?php
        }
        echo "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Menu - Pazzi per la Pizza</title>

<link rel="stylesheet" href="pizzeria.css">
<link href="https://googleapis.com" rel="stylesheet">
</head>
<style>
    /* =========================
   MENU PAGE (Il tuo stile originale invariato)
========================= */

.menu-page{
padding:120px 10%;
text-align:center;
}

.menu-page h2{
font-size:42px;
color:#b22222;
margin-bottom:10px;
}

.menu-page p{
margin-bottom:40px;
color:#333;
}

/* GRID */
.menu-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

/* CARD */
.pizza-card{
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 10px 20px rgba(0,0,0,0.15);
transition:0.3s ease;
}

/* HOVER CARD */
.pizza-card:hover{
transform:translateY(-8px);
box-shadow:0 15px 30px rgba(0,0,0,0.25);
}

/* IMMAGINE */
.pizza-card img{
width:100%;
height:200px;
object-fit:cover;
transition:0.3s ease;
}

/* zoom immagine */
.pizza-card:hover img{
transform:scale(1.05);
}

/* TESTI */
.pizza-card h3{
padding:10px;
color:#b22222;
}

.pizza-card p{
padding:0 10px;
font-size:14px;
color:#555;
min-height: 42px; /* Mantiene i testi allineati */
}

/* PREZZO */
.pizza-card span{
display:block;
padding:15px;
font-size:20px;
font-weight:bold;
color:#228b22;
}

/* RESPONSIVE */
@media(max-width:768px){
.menu-page h2{
font-size:30px;
}
}
</style>
<body>

<?php include 'header.php'; ?>

<section class="menu-page">

<h2>🍕 Il Nostro Menu</h2>
<p>I piatti più buoni della tradizione italiana prodotti nel nostro ristorante</p>

<?php
// Generiamo dinamicamente le quattro sezioni del menu
mostraCategoriaRistorante($conn, 'Antipasti');
mostraCategoriaRistorante($conn, 'Primi');
mostraCategoriaRistorante($conn, 'Secondi');
mostraCategoriaRistorante($conn, 'Dessert');
mostraCategoriaRistorante($conn, 'Pizze');

// Chiudiamo la connessione alla fine del file
$conn->close();
?>

</section>

<script src="pizzeria.js"></script>

</body>
</html>
