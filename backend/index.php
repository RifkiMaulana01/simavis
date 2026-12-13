<?php
session_start();
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');

include "../assets/koneksi.php";
include "../assets/tgl_indo.php";

if(empty($_SESSION['username']) AND empty($_SESSION['password'])){
    echo "<script>document.location='login.php';</script>";
}
else {
    $query_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='".$_SESSION['username']."'");
    $data_admin = mysqli_fetch_assoc($query_admin);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <script src="../assets/ckeditor/ckeditor.js"></script>
    <title>Back-end Web Aplication</title>
</head>
<body>
    <div class="container">
        <h2>Back-end Web Aplication</h2>
        <div class="row">
            <div class="col-sm-3">
                <div class="list-group">
                    <a class="list-group-item" href="index.php?page=admin">Admin</a>
                    <a class="list-group-item" href="index.php?page=kategori">Kategori</a>
                    <a class="list-group-item" href="index.php?page=artikel">Artikel</a>
                    <a class="list-group-item" href="logout.php">Logout</a> <!-- Tambahan menu logout -->
                </div>
            </div>
            <div class="col-sm-9">
                <?php
                switch($_GET['page']){
                    case 'kategori':
                        include "page/kategori.php";
                        break;
                    case 'artikel':
                        include "page/artikel.php";
                        break;
                    default:
                        include "page/admin.php";
                        break;
                }
                ?>
            </div>
        </div>
    </div>
    
    <script src="../assets/jquery-3.6.0.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
</body>
</html>
<?php
}
?>