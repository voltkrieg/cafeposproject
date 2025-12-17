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

    $date = $_POST['date'] ?? null;
    $monthyear = $_POST['monthyear'] ?? null;
    
    $result2 = null;
    $result3 = null;

    if ($monthyear) {
        $separate = explode('-', $monthyear);
        $year = $separate[0];
        $month = $separate[1];
    }

    $sql = "SELECT * FROM REPORTS";
    $result = sqlsrv_query($conn, $sql);

    if ($date) {
        $sql2 =  "SELECT * FROM REPORTS WHERE CAST(SALESDATE AS DATE) = '$date'";
        $result2 = sqlsrv_query($conn, $sql2);
    }

    if ($monthyear) {
        $sql3 = "SELECT * FROM REPORTS WHERE YEAR(SALESDATE) = '$year' AND MONTH(SALESDATE) = '$month'";
        $result3 = sqlsrv_query($conn, $sql3);
    }

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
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
                <a class="nav-link "href="orders.php">Orders</a>
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link" active" aria-current="page" href="#">Reports</a>
                <a class="nav-link" href="#">Settings</a>
                <a class="nav-link" href="logoutprocess.php">Logoff <?php echo $username; ?></a>
            </div>
            </div>
        </div>
        </nav>
        <div class="card text-center m-3" style="width: 50%;">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Sales Date</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <?php
                    if ($result) {
                        while($rows = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                            $d1=$rows['REPORTID'];
                            $d2=$rows['SALESDATE']->format('Y-m-d H:i:s');
                            $d3=$rows['SALES'];
                            echo'<tr>
                                <td>'.$d1.'</td>
                                <td>'.$d2.'</td>
                                <td>PHP '.$d3.'</td>
                            </tr>';
                        }
                    }
                ?>
            </table>
        </div>
        </div>

        <div class="card text-center m-3" style="width: 50%;">
        <div class="card-body">
            <form method="post" action="reports.php">
            <h3>Get Daily Sales</h3>
            <input class="form-control" type="date" placeholder="Default input" aria-label="default input example" name="date">
            <button type="submit" class="btn btn-primary">Submit</button>
                        <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Sales Date</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <?php
                    if ($result2) {
                        while($rows2 = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC)) {
                            $d1=$rows2['REPORTID'];
                            $d2=$rows2['SALESDATE']->format('Y-m-d H:i:s');
                            $d3=$rows2['SALES'];
                            echo'<tr>
                                <td>'.$d1.'</td>
                                <td>'.$d2.'</td>
                                <td>PHP '.$d3.'</td>
                            </tr>';
                        }
                    }
                ?>
            </table>
            </form>
        </div>
        </div>

        <div class="card text-center m-3" style="width: 50%;">
        <div class="card-body">
            <form method="post" action="reports.php">
            <h3>Get Monthly Sales</h3>
            <input class="form-control" type="month" placeholder="Default input" aria-label="default input example" name="monthyear">
            <button type="submit" class="btn btn-primary">Submit</button>
                        <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Sales Date</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <?php
                    if ($result3) {
                        while($rows3 = sqlsrv_fetch_array($result3, SQLSRV_FETCH_ASSOC)) {
                            $d1=$rows3['REPORTID'];
                            $d2=$rows3['SALESDATE']->format('Y-m-d H:i:s');
                            $d3=$rows3['SALES'];
                            echo'<tr>
                                <td>'.$d1.'</td>
                                <td>'.$d2.'</td>
                                <td>PHP '.$d3.'</td>
                            </tr>';
                        }
                    }
                ?>
            </table>
            </form>
        </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>

</html>