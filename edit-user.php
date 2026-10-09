<?php
require_once('koneksi.php');
require_once('function.php');
include_once('templates/header.php');

// mengambil id_user dari url
$id = $_GET['id'];

// query data user berdasarkan id_user
$user = query("SELECT * FROM users WHERE id_user = '$id'")[0];
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="users.php" class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-arrow-left"></i>
                </span>
                <span class="text">Kembali</span>
            </a>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">

                <div class="form-group row">
                    <label for="username" class="col-sm-2 col-form-label">Username</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="username" name="username" value="<?= $user['username'] ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="user_role" class="col-sm-2 col-form-label">User Role</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="user_role" name="user_role">
                            <option value="admin" <?= $user['user_role'] == 'admin' ? 'selected' : '' ?>>Administrator</option>
                            <option value="operator" <?= $user['user_role'] == 'operator' ? 'selected' : '' ?>>Operator</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
// jika ada tombol simpan diklik
if (isset($_POST['simpan'])) {
    if (ubah_user($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'users.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah!');
                document.location.href = 'users.php';
              </script>";
    }
}

include_once('templates/footer.php');
?>