<?php
// logout_admin.php
session_start();
session_destroy();
header("Location: admin_con.php");
exit();
?>