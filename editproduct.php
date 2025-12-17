<?php
$serverName = "DESKTOP-KILKG9D\SQLEXPRESS";
$connectionOptions = [
    "Database"=> "CAFEDATA",
    "UID" => "",
    "Pwd" => "",
    "TrustServerCertificate" => "true",
];
$conn = sqlsrv_connect($serverName, $connectionOptions);


$sql = "SELECT * FROM MENU";
$result = sqlsrv_query($conn, $sql);
$idmenu = $_POST['menuid'];

if ($idmenu !== null) {
    $sql2 = "SELECT * FROM MENU WHERE MENUID IN ('$idmenu')";
    $result2 = sqlsrv_query($conn, $sql2);
    $row2 = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC);
    $name = $row2["NAME"];
    $desc = $row2["DESCRIPTION"];
    $cat = $row2["CATEGORY"];
    $price = $row2["PRICE"];
} else {
    $idmenu = 1;
    $sql2 = "SELECT * FROM MENU WHERE MENUID IN ('$idmenu')";
    $result2 = sqlsrv_query($conn, $sql2);
    $row2 = sqlsrv_fetch_array($result2, SQLSRV_FETCH_ASSOC);
    $name = $row2["NAME"];
    $desc = $row2["DESCRIPTION"];
    $cat = $row2["CATEGORY"];
    $price = $row2["PRICE"];
    }

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Products</title>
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
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link active" aria-current="page" href="#">Edit Products</a>
            </div>
            </div>
        </div>
        </nav>
    <h1 class="m-3">Edit Order</h1>
    <form method="post" action="editproduct.php" enctype="multipart/form-data" >
        <div class="form-floating m-3">
        <select class="form-select" id="floatingSelect" name="menuid" aria-label="Floating label select example">
            <?php
            while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                $d1 = $row['MENUID'];
                $d2 = $row['NAME'];
                $d3 = $row['CATEGORY'];
                echo'<option value="'.$d1.'">'.$d1.' - '.$d2.' ('.$d3.')</option>';
            }   
            ?>
        </select>
        <label for="floatingSelect">Select Menu Products</label>
        </div>
        <button type="submit" class="btn btn-primary m-3">Change</button>
        
    </form>
    <form method="post" action="modifyproduct.php" enctype="multipart/form-data">
        <div class="container p-3">
            <div class="row1">
                <div class="col1">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="menuid" value="<?php echo "$idmenu"; ?>" readonly>
                        <label for="floatingInput">MENUID</label>
                    </div>
                    <div class="input-group flex-nowrap">
                        <span class="input-group-text" id="addon-wrapping">Name</span>
                        <input type="text" class="form-control" placeholder="Name" name="name" aria-label="Name" value="<?php echo $name; ?>" aria-describedby="addon-wrapping" required>
                    </div>
                    <br>
                    <div class="form-floating ">
                        <textarea class="form-control" placeholder="Description" name="desc" id="desc" style="height: 100px" required><?php echo $desc; ?></textarea>
                        <label for="floatingTextarea2">Description</label>
                    </div>
                    <br>
                    <div class="input-group flex-nowrap">
                        <span class="input-group-text" id="addon-wrapping">Price</span>
                        <input type="text" pattern="[0-9]*\.?[0-9]*" class="form-control" placeholder="00.00" name="price" aria-label="Price" aria-describedby="addon-wrapping" value="<?php echo $price; ?>" required>
                    </div>
                    <br>
                    <div class="form-floating">
                        <select class="form-select" id="floatingSelect" name="cat" aria-label="Category" required>
                            <option value="Hot Drinks" <?php echo ($cat == 'Hot Drinks') ? 'selected' : ''; ?>>Hot Drinks</option>
                            <option value="Cold Drinks" <?php echo ($cat == 'Cold Drinks') ? 'selected' : ''; ?>>Cold Drinks</option>
                            <option value="Special" <?php echo ($cat == 'Special') ? 'selected' : ''; ?>>Special</option>
                            <option value="Food" <?php echo ($cat == 'Food') ? 'selected' : ''; ?>>Food</option>
                        </select>
                        <label for="floatingSelect">Category</label>
                    </div>
                    <br>
                    <div class="mb-3">
                        <label for="formFile" class="form-label">Upload Photo</label>
                        <input class="form-control" type="file" name="file" accept=".jpeg, .jpg, .png" id="formFile">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>