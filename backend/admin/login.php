<?php
session_start();
include "../assets/koneksi.php";
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');

if(isset($_POST['username'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $cekKode = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(username) AS jml FROM admin WHERE username='$username' AND password='$password'"));

    if($cekKode['jml'] < 1){
        echo "<script>alert('User tidak terdaftar'); document.location='login.php';</script>";
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
        $data = mysqli_fetch_assoc($query);

        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];

        echo "<script>document.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Back-end Web Aplication</title>
    <link href="../assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <style type="text/css">
        .login-panel {
            margin-top: 20%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-4"></div>
            <div class="col-sm-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Sign In</h3>
                    </div>
                    <div class="panel-body">
                        <form name="form" method="POST" action="">
                            <fieldset>
                                <div class="form-group">
                                    <label>Username:</label>
                                    <input class="form-control" placeholder="username" name="username" type="text" autofocus="true" required="true">
                                </div>
                                <div class="form-group">
                                    <label>Password:</label>
                                    <input class="form-control" placeholder="password" name="password" type="password" required="true">
                                </div>
                                <button type="submit" class="btn btn-success">Login</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/jquery-3.6.0.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>