<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

$id = $_POST["id"];
$name = $_POST["name"];
$cat = $_POST["cat"];
$price = $_POST["price"];
$qty = $_POST["qty"];
$totalprice = (float)$qty * (float)$price;

$sql = "INSERT INTO ORDERS(MENUID, NAME, CATEGORY, QTY, PRICE, TOTALPRICE) VALUES('$id','$name','$cat','$qty','$price','$totalprice')";
$result = sqlsrv_query($conn, $sql);

header("Location: orders.php");
?>