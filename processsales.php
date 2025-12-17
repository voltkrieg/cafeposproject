<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);



$sqlaccount = "SELECT * FROM ACCOUNTS WHERE ISLOGIN IN ('Yes')";
$resultacc = sqlsrv_query($conn, $sqlaccount);
$rowacc = sqlsrv_fetch_array($resultacc, SQLSRV_FETCH_ASSOC);
$fname = $rowacc['FNAME'];
$sname = $rowacc['SNAME'];
$username = $rowacc['USERNAME'];
$acctype = $rowacc['ACCTYPE'];

$conn = sqlsrv_connect($serverName, $connectionOptions);

$total=$_POST['total'];
$sql = "INSERT INTO REPORTS (SALESDATE, SALES) VALUES (GETDATE(), '$total')";
$result = sqlsrv_query($conn, $sql);

$sql2 = "DELETE FROM ORDERS";
$result2 = sqlsrv_query($conn, $sql2);

header("Location: orders.php");

?>