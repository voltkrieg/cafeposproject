<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
error_reporting(E_ERROR | E_PARSE);

$sqlaccount = "UPDATE ACCOUNTS SET ISLOGIN = 'No' WHERE ISLOGIN = 'Yes'";
$resultacc = sqlsrv_query($conn, $sqlaccount);
header("Location: login.php");

?>