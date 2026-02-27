<?php
$selectProducts = mysqli_query($koneksi, "SELECT products.*, categories.category_name 
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC");

$rowProducts = mysqli_fetch_all($selectProducts, MYSQLI_ASSOC);

if (isset($_GET['idDel'])) {
  $idDel = $_GET['idDel'];
  // check foto

  $foto = mysqli_query($koneksi, "SELECT product_photo FROM products WHERE id=$idDel");
  $row = mysqli_fetch_assoc($foto);
  unlink("assets/img/" . $row['product_photo']);
  
  $deleteProduct = mysqli_query($koneksi, "DELETE FROM products WHERE id='$idDel'");
  if ($deleteProduct) {
    header("location:?page=product");
  }
}
?>
<div class="card table-responsive">
  <div class="card-header">
    <h1>PRODUCTS</h1>
  </div>
  <div class="card-body">
    <a href="?page=tambah-edit-product" class="btn btn-primary my-2">ADD</a>
    <table class="table table-bordered text-center">
      <tr>
        <th>No</th>
        <th>Category Name</th>
        <th>Product Name</th>
        <th>Image</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
      <?php
      $no = 1;
      foreach ($rowProducts as $product) {
      ?>
      <tr>
        <td>
          <?= $no++ ?></td>
        <td><?= $product['category_name'] ?></td>
        <td><?= $product['product_name'] ?></td>
        <td><img src="assets/img/<?= $product['product_photo'] ?> " alt="" width="50"></td>
        <td>Rp. <?= number_format($product['product_price'], 2, ',', '.')  ?></td>
        <td><?= $product['qty'] ?></td>
        <td>
          <a class=" btn btn-info btn-sm" href="?page=tambah-edit-product&id=<?= base64_encode($product['id'])?>">
            Edit</a>
          <form action="?page=product&idDel=<?= $product['id'] ?>" method="post"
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