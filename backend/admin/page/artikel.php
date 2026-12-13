<?php
// ==========================================
// BAGIAN 1: LOGIKA PEMROSESAN DATA (ACTION)
// ==========================================
switch($_GET['action']){
    default:
        // Kosong atau default case sebelum menampilkan tabel
        break;

    case 'add':
        // Menampilkan Form Tambah Artikel (Logikanya ada di bagian HTML di bawah)
        break;

    case 'save':
        // Proses Menyimpan Artikel Baru
        if(isset($_POST['tgl'])){
            $tgl      = $_POST['tgl'];
            $judul    = $_POST['judul'];
            $isi      = $_POST['isi'];
            $kategori = $_POST['kategori'];
            
            // array 2 dimensi file upload
            $gambar_nama = $_FILES['gambar']['name'];
            $gambar_temp = $_FILES['gambar']['tmp_name'];
            $gambar_size = $_FILES['gambar']['size'];
            $gambar_type = $_FILES['gambar']['type'];
            
            // cek tipe file yang boleh di upload
            if($gambar_type != 'image/jpeg'
                & $gambar_type != 'image/pjpeg'
                & $gambar_type != 'image/gif'
                & $gambar_type != 'image/png'){
                echo "<script>alert('".$gambar_type.". Gambar tidak di kenali');
                      document.location='index.php?page=artikel&action=add'; </script>";
            }
            else{
                $query=mysqli_query($koneksi,"INSERT INTO artikel
                                    (tgl_artikel, jdl_artikel, isi_artikel, kode_kategori, gambar_artikel, username)
                                    VALUES ('".$tgl."', '".$judul."', '".$isi."', '".$kategori."', '".$gambar_nama."', '".$data_admin['username']."')");
                if($query){
                    move_uploaded_file($gambar_temp, "../img/".$gambar_nama);
                    echo "<script>document.location='index.php?page=artikel';</script>";
                }else{
                    echo "<script>alert('Gagal'); document.location='index.php?page=artikel&action=add';</script>";
                }
            }
        }
        break;

    case 'edit':
        // Menampilkan Form Edit Artikel (Data diambil di bagian HTML di bawah)
        break;

    case 'update':
        // Proses Memperbarui Artikel
        if(isset($_POST['id'])){
            $tgl      = $_POST['tgl'];
            $judul    = $_POST['judul'];
            $isi      = $_POST['isi'];
            $kategori = $_POST['kategori'];
            
            // array 2 dimensi file upload
            $gambar_nama = $_FILES['gambar']['name'];
            $gambar_temp = $_FILES['gambar']['tmp_name'];
            $gambar_size = $_FILES['gambar']['size'];
            $gambar_type = $_FILES['gambar']['type'];
            
            // Jika gambar tidak di upload
            if($gambar_nama == ""){
                $query=mysqli_query($koneksi,"UPDATE artikel SET
                                    tgl_artikel='".$tgl."',
                                    jdl_artikel='".$judul."',
                                    isi_artikel='".$isi."',
                                    kode_kategori='".$kategori."'
                                    WHERE id_artikel='".$_POST['id']."'");
                if($query){
                    echo "<script>document.location='index.php?page=artikel'; </script>";
                }else{
                    echo "<script>alert('Gagal');
                          document.location='index.php?page=artikel&action=edit&id=".$_POST['id']."';
                          </script>";
                }
            }
            // jika gambar di upload ulang
            else{
                // cek tipe file yang boleh di upload
                if($gambar_type != 'image/jpeg'
                    & $gambar_type != 'image/pjpeg'
                    & $gambar_type != 'image/gif'
                    & $gambar_type != 'image/png'){
                    echo "<script>alert('".$gambar_type.". Gambar tidak di kenali');
                          document.location='index.php?page=artikel&action=edit&id=".$_POST['id']."';
                          </script>";
                }
                else{
                    $query=mysqli_query($koneksi,"UPDATE artikel SET
                                        tgl_artikel='".$tgl."',
                                        jdl_artikel='".$judul."',
                                        isi_artikel='".$isi."',
                                        kode_kategori='".$kategori."',
                                        gambar_artikel='".$gambar_nama."'
                                        WHERE id_artikel='".$_POST['id']."'");
                    if($query){
                        // upload gambar baru
                        move_uploaded_file($gambar_temp,"../img/".$gambar_nama);
                        // hapus gambar sebelumnya
                        unlink("../img/".$_POST['gambar_lama']);
                        echo "<script>document.location='index.php?page=artikel'; </script>";
                    }else{
                        echo "<script>alert('Gagal');
                              document.location='index.php?page=artikel&action=edit&id=".$_POST['id']."';
                              </script>";
                    }
                }
            }
        }
        break;

    case 'hapus':
        // Catatan: Logika hapus tidak ada di gambar Anda, 
        // namun jalurnya sudah disiapkan di dalam switch.
        break;
}
?>

<?php
// ==========================================
// BAGIAN 2: TAMPILAN INTERFACE (TAMPIL/ADD/EDIT)
// ==========================================

// KONDISI 1: JIKA ACTION = ADD (FORM TAMBAH ARTIKEL)
if($_GET['action'] == 'add'){
?>
    <form method="POST" action="index.php?page=artikel&action=save" enctype="multipart/form-data">
        <label>Kategori:</label>
        <select name="kategori" class="form-control" required="true">
            <option value="">Pilih:</option>
            <?php
            $query_kategori=mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY urut_kategori ASC");
            while($data_kategori=mysqli_fetch_assoc($query_kategori)){
                ?>
                <option value="<?=$data_kategori['kode_kategori']?>"><?=$data_kategori['nama_kategori']?></option>
                <?php
            }
            ?>
        </select>
        
        <label>Tanggal:</label>
        <input type="datetime" name="tgl" class="form-control" required="true" value="<?=date("Y-m-d H:i:s")?>">
        
        <label>Judul:</label>
        <input type="text" name="judul" class="form-control" required="true">
        
        <label>Gambar:</label>
        <input type="file" name="gambar" class="form-control" required="true">
        
        <label>Isi:</label>
        <textarea name="isi" id="editor" class="form-control" required="true"></textarea><br>
        
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="index.php?page=artikel" class="btn btn-default">KEMBALI</a>
    </form>

<?php
// KONDISI 2: JIKA ACTION = EDIT (FORM UBAH ARTIKEL)
} elseif($_GET['action'] == 'edit'){
    $query=mysqli_query($koneksi,"SELECT * FROM artikel a
                        INNER JOIN kategori b ON a.kode_kategori=b.kode_kategori
                        INNER JOIN admin c ON a.username=c.username
                        WHERE a.id_artikel='".$_GET['id']."'");
    $data=mysqli_fetch_assoc($query);
?>
    <form method="POST" action="index.php?page=artikel&action=update" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?=$data['id_artikel']?>">
        <input type="hidden" name="gambar_lama" value="<?=$data['gambar_artikel']?>">
        
        <label>Kategori:</label>
        <select name="kategori" class="form-control" required="true">
            <option value="<?=$data['kode_kategori']?>"><?=$data['nama_kategori']?></option>
            <?php
            $query_kategori=mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY urut_kategori ASC");
            while($data_kategori=mysqli_fetch_assoc($query_kategori)){
                if($data_kategori['kode_kategori'] <> $data['kode_kategori']){
                    ?>
                    <option value="<?=$data_kategori['kode_kategori']?>"><?=$data_kategori['nama_kategori']?></option>
                    <?php
                }
            }
            ?>
        </select>
        
        <label>Tanggal:</label>
        <input type="datetime" name="tgl" class="form-control" required="true" value="<?=$data['tgl_artikel']?>">
        
        <label>Judul:</label>
        <input type="text" name="judul" class="form-control" required="true" value="<?=$data['jdl_artikel']?>">
        
        <label>Gambar:</label>
        <img src="../img/<?=$data['gambar_artikel']?>" class="img-responsive"><br>
        <input type="file" name="gambar" class="form-control">
        
        <label>Isi:</label>
        <textarea name="isi" id="editor" class="form-control" required="true"><?=$data['isi_artikel']?></textarea><br>
        
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="index.php?page=artikel" class="btn btn-default">KEMBALI</a>
    </form>

<?php
// KONDISI DEFAULT: MENAMPILKAN TABEL DAFTAR ARTIKEL
} else {
?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Admin</th>
                <th>
                    <a href="index.php?page=artikel&action=add" class="btn btn-sm btn-primary">
                        <span class="glyphicon glyphicon-plus"></span> Add
                    </a>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor=1;
            $query=mysqli_query($koneksi,"SELECT * FROM artikel a
                                INNER JOIN kategori b ON a.kode_kategori=b.kode_kategori
                                INNER JOIN admin c ON a.username=c.username
                                ORDER BY a.tgl_artikel DESC");
            while($data=mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td><?=$nomor;?></td>
                    <td><?=tgljm_bln($data['tgl_artikel']);?></td>
                    <td><?=$data['jdl_artikel'];?></td>
                    <td><?=$data['nama_kategori'];?></td>
                    <td><?=$data['nama'];?></td>
                    <td>
                        <a href="index.php?page=artikel&action=edit&id=<?=$data['id_artikel'];?>" class="btn btn-sm btn-warning">
                            <span class="glyphicon glyphicon-pencil"></span>
                        </a>
                        <a href="index.php?page=artikel&action=hapus&id=<?=$data['id_artikel'];?>" class="btn btn-sm btn-danger">
                            <span class="glyphicon glyphicon-trash"></span>
                        </a>
                    </td>
                </tr>
                <?php
                $nomor++;
            }
            ?>
        </tbody>
    </table>
<?php 
} 
?>