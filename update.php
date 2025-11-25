<?php
include "trashcaster.php";

$cat = $_POST["Category"] ?? "All";

ob_start();
Add_row($mysqli, $cat);
echo ob_get_clean();
?>
