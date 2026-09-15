<?php
// logout_centre.php
session_start();
session_destroy();
header("Location: con_sante.php");
exit();
?>