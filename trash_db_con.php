<?php
$env = parse_ini_file(__DIR__ . '/.env');

$mysqli = new mysqli(
  $env['db_address'],
  $env['db_username'],
  $env['db_password'],
  $env['db_name']
);

// Check connection
if ($mysqli->connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli->connect_error;
  exit();
}