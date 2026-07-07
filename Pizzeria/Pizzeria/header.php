<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header> 
    <nav>  
        <!-- Il logo della pizzeria senza stili in linea così può animarsi tramite CSS -->
        <a href="pizza.php" class="logo">🍕 Pazzi per la Pizza</a>  
        
        <ul class="nav-menu">  
            <li><a href="pizza.php">Home</a></li> 
            <li><a href="menu.php">Menu</a></li> 
            <li><a href="prenotazioni.php">Prenotazioni</a></li> 
            <li><a href="contatti.php">Contatti</a></li> 
            <li><a href="galleria.php">Galleria</a></li>  
            
            <!-- Se l'utente è loggato, mostra il tasto Esci direttamente nel menu -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php" style="color: #ffd700; font-weight: bold;">Esci</a></li>
            <?php endif; ?>
        </ul>  
        
        <!-- Menu Hamburger coerente per il responsive -->
        <div class="hamburger"> 
            <span></span> <span></span> <span></span> 
        </div>  
    </nav> 
</header>
