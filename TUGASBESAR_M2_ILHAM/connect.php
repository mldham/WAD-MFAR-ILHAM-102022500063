<?php
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "laundryAbah"; 

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    http_response_code(500);
    exit('gagal bos');
}

mysqli_set_charset($conn, 'utf8mb4');

?>