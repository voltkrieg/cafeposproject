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

$sql1 = "SELECT * FROM MENU 
         LEFT JOIN FILES ON MENU.MENUID = FILES.MENUID 
         AND FILES.FILEID = (
             SELECT MAX(FILEID) FROM FILES WHERE MENUID = MENU.MENUID
         )
         WHERE CATEGORY IN ('Hot Drinks')";
$result1 = sqlsrv_query($conn, $sql1);
$sql2 = "SELECT * FROM MENU 
         LEFT JOIN FILES ON MENU.MENUID = FILES.MENUID 
         AND FILES.FILEID = (
             SELECT MAX(FILEID) FROM FILES WHERE MENUID = MENU.MENUID
         )
         WHERE CATEGORY IN ('Cold Drinks')";
$result2 = sqlsrv_query($conn, $sql2);
$sql3 = "SELECT * FROM MENU 
         LEFT JOIN FILES ON MENU.MENUID = FILES.MENUID 
         AND FILES.FILEID = (
             SELECT MAX(FILEID) FROM FILES WHERE MENUID = MENU.MENUID
         )
         WHERE CATEGORY IN ('Special')";
$result3 = sqlsrv_query($conn, $sql3);
$sql4 = "SELECT * FROM MENU 
         LEFT JOIN FILES ON MENU.MENUID = FILES.MENUID 
         AND FILES.FILEID = (
             SELECT MAX(FILEID) FROM FILES WHERE MENUID = MENU.MENUID
         )
         WHERE CATEGORY IN ('Food')";
$result4 = sqlsrv_query($conn, $sql4);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="branding.css">
  </head>
  <body>
        <nav class="navbar navbar-expand-lg pal1 shadow navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
            <img src="assets/iconw.png" alt="Bootstrap" width="30">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" href="home.php">Home</a>
                <a class="nav-link"href="orders.php">Orders</a>
                <a class="nav-link active" aria-current="page" href="#">Products</a>
                <a class="nav-link" href="reports.php">Reports</a>
                <a class="nav-link" href="#">Settings</a>
                <a class="nav-link" href="logoutprocess.php">Logoff <?php echo $username; ?></a>
            </div>
            </div>
        </div>
        </nav>
        <div class="container p-5">
            <div class="row1">
                <div class="col1">
                    <h3>Hot Drinks</h3>
                    <?php
                        while ($rows1 = sqlsrv_fetch_array($result1, SQLSRV_FETCH_ASSOC)) {
                            $d1 = $rows1["NAME"];
                            $d2 = $rows1["DESCRIPTION"];
                            $d3 = $rows1["PRICE"];
                            $d4 = $rows1["FILEPATH"];
                            echo'
                                <div class="card" style="width: 18rem;">
                                <img src="'.$d4.'" height="300px" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">'.$d1.'</h5>
                                    <p class="card-text">'.$d2.'</p>
                                    <h6 class="card-title">PHP '.$d3.'</h5>
                                </div>
                                </div>
                            ';

                        }
                            

                    ?>
                </div>

                <div class="col1">
                    <h3>Cold Drinks</h3>
                    <div class="hstack gap-2">
                        <?php
                        while ($rows2 = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC)) {
                            $d1 = $rows2["NAME"];
                            $d2 = $rows2["DESCRIPTION"];
                            $d3 = $rows2["PRICE"];
                            $d4 = $rows2["FILEPATH"];

                            echo'
                                <div class="card" style="width: 18rem;">
                                <img src="'.$d4.'" height="300px" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">'.$d1.'</h5>
                                    <p class="card-text">'.$d2.'</p>
                                    <h6 class="card-title">PHP '.$d3.'</h5>
                                </div>
                                </div>
                            ';

                        }
                            


                    ?>
                    </div>
                </div>

                <div class="col1">
                    <h3>Special</h3>
                    <?php
                        while ($rows3 = sqlsrv_fetch_array($result3, SQLSRV_FETCH_ASSOC)) {
                            $d1 = $rows3["NAME"];
                            $d2 = $rows3["DESCRIPTION"];
                            $d3 = $rows3["PRICE"];
                            $d4 = $rows3["FILEPATH"];

                            echo'
                                <div class="card" style="width: 18rem;">
                                <img src="'.$d4.'" height="300px" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">'.$d1.'</h5>
                                    <p class="card-text">'.$d2.'</p>
                                    <h6 class="card-title">PHP '.$d3.'</h5>
                                </div>
                                </div>
                            ';

                        }
                            

                    ?>
                </div>

                <div class="col1">
                    <h3>Food</h3>
                                            <?php
                        while ($rows4 = sqlsrv_fetch_array($result4, SQLSRV_FETCH_ASSOC)) {
                            $d1 = $rows4["NAME"];
                            $d2 = $rows4["DESCRIPTION"];
                            $d3 = $rows4["PRICE"];
                            $d4 = $rows4["FILEPATH"];

                            echo'
                                <div class="card" style="width: 18rem;">
                                <img src="'.$d4.'" height="300px" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">'.$d1.'</h5>
                                    <p class="card-text">'.$d2.'</p>
                                    <h6 class="card-title">PHP '.$d3.'</h5>
                                </div>
                                </div>
                            ';

                        }
                            

                    ?>
                    </div>
                </div>

                <?php
            if ($acctype == 'Admin') {
                echo '<br>
                <div class="col1">
                    <div class="card" style="width: 18rem;">
                        <div class="card-body">
                            <button type="button" class="btn btn-primary" onclick="window.location.href=\'makeproduct.html\'">Make Product</button>
                            <button type="button" class="btn btn-primary" onclick="window.location.href=\'editproduct.php\'">Edit Product</button>
                        </div>
                    </div>
                </div>';
            }
            ?>
                
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>