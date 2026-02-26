<?php
$selectUser = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");

$rows = mysqli_fetch_all($selectUser, MYSQLI_ASSOC);
// mysqli_fetch_assoc($selectUser);
if (isset($_GET['idDel'])) {
  $idDel = $_GET['idDel'];
  $deleteUser = mysqli_query($koneksi, "DELETE FROM users WHERE id='$idDel'");
  if ($deleteUser) {
    header("location:?page=user");
  }
}

?>
<div class="card table-responsive">
  <div class="card-header">
    <h1>USERS</h1>
  </div>
  <div class="card-body">
    <a href="?page=tambah-edit-user" class="btn btn-primary my-2">ADD</a>
    <table class="table table-bordered text-center">
      <tr>
        <th>No</th>
        <th>Email</th>
        <th>Username</th>
        <th>Actions</th>
      </tr>
      <?php
      $no = 1;
      foreach ($rows as $row) {
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td>
          <?= $row['email'] ?></td>
        <td>
          <?= $row['name'] ?></td>
        <td>
          <a class="btn btn-info btn-sm" href="?page=tambah-edit-user&id=<?= base64_encode($row['id']) ?>">Edit</a>
          <form action="?page=user&idDel=<?= $row['id'] ?>" method="post"
            onclick="return confirm('Apakah anda yakin data ini akan di delete?')" class="d-inline">
            <button class="btn btn-danger btn-sm" href="">Delete</button>
          </form>
        </td>
      </tr>
      <?php
      } ?>
    </table>
  </div>
</div>