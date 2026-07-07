<?php
session_start();
session_unset();
session_destroy();
header("Location: pizza.php");
exit;
?>
