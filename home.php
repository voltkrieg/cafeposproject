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

$sqlaccount = "SELECT * FROM ACCOUNTS WHERE ISLOGIN IN ('Yes')";
$resultacc = sqlsrv_query($conn, $sqlaccount);
$rowacc = sqlsrv_fetch_array($resultacc, SQLSRV_FETCH_ASSOC);
$fname = $rowacc['FNAME'];
$sname = $rowacc['SNAME'];
$username = $rowacc['USERNAME'];
$acctype = $rowacc['ACCTYPE'];

$sqltoday = "SELECT * FROM REPORTS WHERE CAST(SALESDATE AS DATE) = CAST(GETDATE() AS DATE)";
$result = sqlsrv_query($conn, $sqltoday);
$totaldaily = 0;

$sql2 = "SELECT * FROM ORDERS";
$result2 = sqlsrv_query($conn, $sql2);
$sum = 0;

$sql3 = "SELECT * FROM MENU 
         LEFT JOIN FILES ON MENU.MENUID = FILES.MENUID 
         AND FILES.FILEID = (
             SELECT MAX(FILEID) FROM FILES WHERE MENUID = MENU.MENUID
         )";
$result3 = sqlsrv_query($conn, $sql3);


$menuItems = [];
if ($result3) {
    while ($row = sqlsrv_fetch_array($result3, SQLSRV_FETCH_ASSOC)) {
        $menuItems[] = $row;
    }
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>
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
                <a class="nav-link active" aria-current="page" href="#">Home</a>
                <a class="nav-link "href="orders.php">Orders</a>
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link" href="reports.php">Reports</a>
                <a class="nav-link" href="#">Settings</a>
                <a class="nav-link" href="logoutprocess.php">Logoff <?php echo $username; ?></a>
            </div>
            </div>
        </div>
        </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <div class="container text-center">
        <div class="row1 m-4">
            <div class="col1">
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="false">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <?php
            foreach ($menuItems as $index => $item) {
                $slideIndex = $index + 1;
                echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="'.$slideIndex.'" aria-label="Slide '.($slideIndex + 1).'"></button>';
            }

    ?>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/banner.png" class="d-block w-100" height="300px" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Our Products</h5>
          </div>
    </div>
    <?php
        if ($result3){
            foreach ($menuItems as $row) {
                $d1 = $row['NAME'];
                $d2 = $row['DESCRIPTION'];
                $d3  = $row['CATEGORY'];
                $d4 = $row['FILEPATH'];
                

                echo '<div class="carousel-item">';
                echo '  <img src="'.$d4.'" class="d-block w-100" height="300px" alt="'.$d1.'">';
                echo '  <div class="carousel-caption d-none d-md-block">';
                echo '    <h5>'.$d1.' ('.$d3.')</h5>';
                echo '    <p>'.$d2.'</p>';
                echo '  </div>';
                echo '</div>';
            }
        }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
            </div>
            <div class="col1">
                <div class="card">
                <div class="card-body align-middle" style="width: 50%" >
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
                        while($rows = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                            $d1=$rows['REPORTID'];
                            $d2=$rows['SALESDATE']->format('Y-m-d H:i:s');
                            $d3=$rows['SALES'];
                            $totaldaily+=1;
                            $totalsales+=$d3;
                            echo'<tr>
                                <td>'.$d1.'</td>
                                <td>'.$d2.'</td>
                                <td>PHP '.$d3.'</td>
                            </tr>';
                        }
                    }
                ?>
                <h3>Today's Sales</h3>
                <h6>Daily Total: <?php echo $totaldaily;?></h6>
                <h6>Sales: PHP <?php echo $totalsales;?></h6>
                </table>
                </div>
                </div>
                
            </div>
                        <div class="col1">
                <div class="card">
                <div class="card-body align-middle" style="width: 50%" >
                <h3>Current Order</h3> 
                <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Menu ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>QTY</th>
                        <th>Price Each</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <?php
                    while($rows2 = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC)) {
                        $d1=$rows2['ORDERID'];
                        $d2=$rows2['MENUID'];
                        $d3=$rows2['NAME'];
                        $d4=$rows2['CATEGORY'];
                        $d5=$rows2['QTY'];
                        $d6=$rows2['PRICE'];
                        $d7=$rows2['TOTALPRICE'];
                        $sum = $sum + $d7;
                        echo'<tr>
                            <td>'.$d1.'</td>
                            <td>'.$d2.'</td>
                            <td>'.$d3.'</td>
                            <td>'.$d4.'</td>
                            <td>'.$d5.'</td>
                            <td>'.$d6.'</td>
                            <td>'.$d7.'</td>
                        </tr>';
                    }
                ?>
            </table>
            
                </div>
                </div>
                
            </div>
        </div>
    </div>
  </body>
</html>