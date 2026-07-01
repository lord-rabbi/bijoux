<?php
require_once 'includes/config.php';

unset($_SESSION['client']);
unset($_SESSION['client_nom']);

header('Location: index.php');
exit;
?>