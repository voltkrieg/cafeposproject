<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

$username = $_POST['username'];
$password = $_POST['password'];
$sql = "SELECT * FROM ACCOUNTS WHERE USERNAME IN ('$username') AND PASSWORD IN ('$password')";
$result = sqlsrv_query($conn, $sql);
$row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
if ($row == null) {
    echo "Invalid Credentials";
}else{
    $sql2 = "UPDATE ACCOUNTS SET ISLOGIN = 'Yes' WHERE USERNAME = '$username' AND PASSWORD = '$password'";
    $result2 = sqlsrv_query($conn, $sql2);
    header("Location: home.php");
}

?>