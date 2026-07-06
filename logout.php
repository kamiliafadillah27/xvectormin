<?php
session_start();
session_unset();
session_destroy();
header("location: login.php"); // Atau ke index.php jika tidak pakai login page
exit();
?>