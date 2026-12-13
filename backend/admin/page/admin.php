<?php
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action){
    // ================= FORM TAMBAH DATA =================
    case 'add':
        ?>
        <form method="POST" action="index.php?page=admin&action=save">
            <label>Username:</label>
            <input type="text" name="username" class="form-control" required>

            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>

            <label>Nama Admin:</label>
            <input type="text" name="nama" class="form-control" required>

            <br>
            <button type="submit" class="btn btn-primary">SIMPAN</button>
            <a href="index.php?page=admin" class="btn btn-default">KEMBALI</a>
        </form>
        <?php
        break;
    
    // ================= PROSES SIMPAN DATA =================
    case 'save':
        if(isset($_POST['username'])){
            $username = $_POST['username'];
            $password = md5($_POST['password']); 
            $nama = $_POST['nama'];

            // Nama kolom disesuaikan: username, password, nama
            $query = mysqli_query($koneksi, "INSERT INTO admin (username, password, nama) VALUES ('$username', '$password', '$nama')");

            if($query){
                echo "<script>document.location='index.php?page=admin';</script>";
            }else{
                echo "<script>alert('Gagal Menyimpan'); document.location='index.php?page=admin&action=add';</script>";
            }
        }
        break;

    // ================= FORM EDIT DATA =================
    case 'edit':
        $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='".$_GET['id']."'");
        $data = mysqli_fetch_assoc($query);
        ?>
        <form method="POST" action="index.php?page=admin&action=update">
            <label>Username:</label>
            <input type="text" name="username" class="form-control" value="<?= $data['username']?>" readonly>

            <label>Nama Admin:</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama']?>" required>
            
            <br>
            <button type="submit" class="btn btn-primary">UPDATE</button>
            <a href="index.php?page=admin" class="btn btn-default">KEMBALI</a>
        </form>
        <?php
        break;

    // ================= PROSES UPDATE DATA =================
    case 'update':
        if(isset($_POST['username'])){
            $username = $_POST['username'];
            $nama = $_POST['nama'];
            
            $query = mysqli_query($koneksi, "UPDATE admin SET nama='$nama' WHERE username='$username'");
            if($query){
                echo "<script>document.location='index.php?page=admin';</script>";
            }else{
                echo "<script>alert('Gagal Update'); document.location='index.php?page=admin&action=edit&id=$username';</script>";
            }
        }
        break;

    // ================= PROSES RESET PASSWORD =================
    case 'resset':
        $username = $_GET['id'];
        $password_baru = md5("123456"); 
        
        $query = mysqli_query($koneksi, "UPDATE admin SET password='$password_baru' WHERE username='$username'");
        if($query){
            echo "<script>alert('Password berhasil direset menjadi: 123456'); document.location='index.php?page=admin';</script>";
        }else{
            echo "<script>alert('Gagal Reset Password'); document.location='index.php?page=admin';</script>";
        }
        break;

    // ================= PROSES HAPUS DATA =================
    case 'hapus':
        $query = mysqli_query($koneksi, "DELETE FROM admin WHERE username='".$_GET['id']."'");
        if($query){
            echo "<script>document.location='index.php?page=admin';</script>";
        }else{
            echo "<script>alert('Gagal Hapus'); document.location='index.php?page=admin';</script>";
        }
        break;

    // ================= TAMPILAN UTAMA TABEL (DEFAULT) =================
    default:
        ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Admin</th>
                    <th>
                        <a href="index.php?page=admin&action=add" class="btn btn-sm btn-primary">
                         <span class="glyphicon glyphicon-plus"></span>Add</a></th>

                    </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM admin");
                while($data = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= $data['username']; ?></td>
                    <td><?= $data['nama']; ?></td> <td>
                        <a href="index.php?page=admin&action=edit&id=<?= $data['username'];?>"                        
                         class="btn btn-sm btn-warning"><span class="glyphicon glyphicon-pencil"> Edit</span></a>
                        <a href="index.php?page=admin&action=resset&id=<?= $data['username'];?>" class="btn btn-sm btn-info">Reset</a>
                        <a href="index.php?page=admin&action=hapus&id=<?= $data['username'];?>" 
                        class="btn btn-sm btn-danger"><span class="glyphicon glyphicon-trash"> Hapus</span></a>

                    </td>
                </tr>
                <?php
                    $nomor++;  
                } 
                ?>
            </tbody>
        </table>
        <?php
        break;
}
?>