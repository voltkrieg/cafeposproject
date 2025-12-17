<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}else{
    echo "Connection Success";
}

$id = $_POST["id"];
$sql = "DELETE FROM ORDERS WHERE ORDERID IN ('$id')";
$result = sqlsrv_query($conn, $sql);

header("Location: orders.php")

?>