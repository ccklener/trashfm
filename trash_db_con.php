<?php
$mysqli = new mysqli("localhost","2hberno","super-secret-password","ccklener");

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}
?>
