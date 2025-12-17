<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

$sql = "SELECT * FROM ACCOUNTS WHERE ISLOGIN IN ('YES')";
$result = sqlsrv_query($conn, $sql);
$row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
if ($row == null) { 
} else {
    header("Location: home.php");
}

?>
<!DOCTYPE html>
<html data-bs-theme="branding">
    <head>
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="branding.css">
    </head>
    <body>
        <div class="container text-center position-absolute top-50 start-50 translate-middle">

            <div class="row align-items-center sm-6">
                <div class="col-sm-3">
                </div>
                <div class="col">
                    <div class="border rounded p-4">
                        <br>
                            <div class="col">
                                <img src="assets/logo.png" height="100px">
                                <br>
                            </div>
                        <br>
                        <h4>Login</h4>
                        <br>    
                        <form method="post" action="loginprocess.php">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingInput" name="username" placeholder="Username">
                            <label for="floatingInput">Username</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="floatingInput" name="password" placeholder="Password">
                            <label for="floatingInput">Password</label>
                        </div>
                        <div class="d-grid gap-2 d-md-block">
                            <button class="btn btn-primary" type="submit">Login</button>
                            <button class="btn btn-primary" type="button" onclick="window.location.href='register.html'">Register</button>
                        </div>
                        <br>
                        </form>
                    </div>
                </div>
                <div class="col-sm-3">
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col">
                </div>
                <div class="col">
                </div>
                <div class="col">
                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>