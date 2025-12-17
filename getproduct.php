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

$name = $_POST['name'];
$desc = $_POST['desc'];
$cat = $_POST['cat'];
$price = $_POST['price'];

$sql = "INSERT INTO MENU(NAME,DESCRIPTION,CATEGORY,PRICE) VALUES('$name','$desc','$cat','$price')";
$result = sqlsrv_query($conn, $sql);

$destination = "uploads/";
$filename = basename($_FILES['file']['name']);
$finalfilepath = $destination .'/'. $filename;
$allowtypes = array('jpg','jpeg','png');
$filetype = pathinfo( $finalfilepath, PATHINFO_EXTENSION );

if(in_array(strtolower($filetype),$allowtypes)){
    $finalfolder=move_uploaded_file($_FILES['file']['tmp_name'], $finalfilepath);
    if($finalfolder){
        $sql85="SELECT MAX(MENUID) AS MENUID FROM MENU";
        $result2=sqlsrv_query($conn,$sql85);
        $resultarray=sqlsrv_fetch_array($result2);
        $menuid=$resultarray['MENUID'];

        $sql2="INSERT INTO FILES (FILENAME, FILEPATH, FILEDATE, MENUID) VALUES('$filename', '$finalfilepath', GETDATE(), '$menuid')";
        $result3=sqlsrv_query($conn,$sql2);

    }
}

?>