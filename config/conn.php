<?php
// database connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'new_php_db';

try {
    $conn = mysqli_connect($host, $user, $password, $database);
} catch (mysqli_sql_exception $e) {
    echo 'SERVER ERROR! ' . $e->getMessage();
    die;
}
?>