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
}

$fname = $_POST['fname'];
$sname = $_POST['sname'];
$username = $_POST['username'];
$confirmpassword = $_POST['confirmpassword'];
$password = $_POST['password'];
$acctype = $_POST['acctype'];

$sqlc = "SELECT * FROM ACCOUNTS WHERE USERNAME IN ('$username')";
$resultc = sqlsrv_query($conn, $sqlc);
$row = sqlsrv_fetch_array( $resultc, SQLSRV_FETCH_ASSOC);
if ($row == null) {
    if ($confirmpassword == $password) {
    $sql = "INSERT INTO ACCOUNTS (FNAME,SNAME,USERNAME,PASSWORD,ACCTYPE,ISLOGIN) VALUES ('$fname','$sname','$username','$password','$acctype','No')";
    $result = sqlsrv_query($conn, $sql);
    if ($result === true){echo '<div class="alert alert-success" role="alert">
  Account Created
</div>'; }
}else{
    echo '<div class="alert alert-warning" role="alert">
  Password Not Matching
</div>';    
}
}else{
    echo '<div class="alert alert-warning" role="alert">
  Username Exists
</div>';    
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>