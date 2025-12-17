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

$conn = sqlsrv_connect($serverName, $connectionOptions);

$sql = "SELECT * FROM MENU";
$result = sqlsrv_query($conn, $sql);
$sql2 = "SELECT * FROM ORDERS";
$result2 = sqlsrv_query($conn, $sql2);
$sum = 0;

$id = $_POST["idprod"];
if ($id != null){
    $sql3 = "SELECT * FROM MENU WHERE MENUID IN ('$id')";
    $result3 = sqlsrv_query($conn, $sql3);
    $rows3 = sqlsrv_fetch_array($result3, SQLSRV_FETCH_ASSOC);
    $name = $rows3["NAME"];
    $categ = $rows3["CATEGORY"];
    $price = $rows3["PRICE"];
    }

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
                <a class="nav-link active" aria-current="page" href="#">Orders</a>
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link" href="reports.php">Reports</a>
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
            <form method="post" action="processsales.php">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="total" value="<?php echo $sum; ?>" readonly>
                    <label for="floatingInput">Total</label>
                </div>
                <button type="submit" class="btn btn-primary" name="submit" >Got Paid</button>
            </form>
        </div>
        </div>
        <div class="card text-center m-3" style="width: 50%;">
        <div class="card-body">
            <h5 class="card-title">Make new Order</h5>
            <div class="form-floating">
            <form method="post" action="orders.php">
                <select class="form-select" id="floatingSelect" aria-label="Floating label select example" name="idprod" >
                    <?php
                        while ($rows1 = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                            $d1=$rows1['MENUID'];
                            $d2=$rows1['NAME'];
                            $d3=$rows1['CATEGORY'];
                            $d4=$rows1['PRICE'];
                            echo '<option value='.$d1.'> '.$d2.' ('.$d3.')';
                        }

                    ?>
                </select>
                <button type="submit" class="btn btn-secondary m-3" name="submit" >Select</button>
            </form>
            <form method="post" action="processorder.php">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" value="<?php echo $id; ?>" readonly>
                    <label for="floatingInput">Menu Product ID</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="name" value="<?php echo $name; ?>" readonly>
                    <label for="floatingInput">Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="cat" value="<?php echo $categ; ?>" readonly>
                    <label for="floatingInput">Category</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="price" value="<?php echo $price; ?>" readonly>
                    <label for="floatingInput">Price</label>
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="exampleFormControlInput1" placeholder="1" min="1" value="1" minlength="1" name="qty">
                </div>
                <button type="submit" class="btn btn-primary" name="submit" >Submit</button>
                </div>
            </form>
        </div>
        </div>
            
        <?php
            if ($acctype == 'Admin') {
                echo '<form method="post" action="deleteorder.php">
        <div class="card text-center m-3" style="width: 50%;">
            <div class="card-body">
            <h5 class="card-title">Delete An Order</h5>

            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="id">
                <label for="floatingInput">Insert Order ID</label>
            </div>

            <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </div>
        </form>';
                }
        ?>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>