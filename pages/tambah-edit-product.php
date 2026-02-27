<?php
$selectCategories = mysqli_query($koneksi, "SELECT * FROM categories");
$rowCategories = mysqli_fetch_all($selectCategories, MYSQLI_ASSOC);

if (isset($_POST['add'])) {
  $category_id = $_POST['category_id'];
  $product_name = $_POST['product_name'];
  $product_price = $_POST['product_price'];
  $qty = $_POST['qty'];
  $product_desc = $_POST['product_desc'];
  $is_active = isset($_POST['is_active']) ? 1 : 0;
  $product_photo = $_FILES['product_photo'];
  if ($product_photo['error'] == 0) {
    $fileName = uniqid() . "_" . basename($product_photo['name']);
    $filePath = "assets/img/" . $fileName;
    move_uploaded_file($product_photo['tmp_name'], $filePath);

    $insertProduct = mysqli_query($koneksi, "INSERT INTO products (category_id, product_name,  product_price, qty, product_desc, is_active, product_photo) VALUES ('$category_id', '$product_name', '$product_price', '$qty', '$product_desc', '$is_active', '$fileName')");

    if ($insertProduct) {
      header("location:?page=product");
    }
  }
}

if (isset($_GET['id'])) {
  $idEdit = base64_decode($_GET['id']);

  $selectProduct = mysqli_query($koneksi, "SELECT * FROM products WHERE id='$idEdit'");
  $rowProduct = mysqli_fetch_assoc($selectProduct);

  if (isset($_POST['edit'])) {
    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $qty = $_POST['qty'];
    $product_desc = $_POST['product_desc'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $product_photo = $_FILES['product_photo'];

    $uploadfoto = "";
    if ($product_photo['error'] == 0) {
      $fileName = uniqid() . "_" . basename($product_photo['name']);
      $filePath = "assets/img/" . $fileName;
      if (move_uploaded_file($product_photo['tmp_name'], $filePath)) {
        if (file_exists("assets/img/" . $rowProduct['product_photo'])) {
          unlink("assets/img/" . $rowProduct['product_photo']);
        }
        $uploadfoto = "product_photo='$fileName',";
      } else {
        echo "GAGAL UPLOAD FOTO BARU!";
      }
    }

    $updateProduct = mysqli_query($koneksi, "UPDATE products SET category_id='$category_id',product_name='$product_name',$uploadfoto product_price='$product_price',qty='$qty',product_desc='$product_desc',is_active='$is_active' WHERE id='$idEdit'");

    if ($updateProduct) {
      header("location:?page=product");
      exit;
    }
  }
}

?>
<div class="card">
  <div class="card-header">
    <h1>
      <?= (isset($_GET['id'])) ? 'EDIT' : 'ADD' ?> PRODUCT
    </h1>
  </div>
  <div class="card-body">
    <form action="" method="post" enctype="multipart/form-data">
      <label for="" class="form-label">Category Name</label>
      <select name="category_id" class="form-select" required>
        <option value="">--Choose Category--</option>
        <?php foreach ($rowCategories as $categories) {
          if ($categories['category_name'] !== 'All Menus') {
        ?>
        <option value="<?= $categories['id'] ?>"
          <?= isset($_GET['id']) && $categories['id'] == $rowProduct['category_id'] ? 'selected' : "" ?>>
          <?= $categories['category_name'] ?>
        </option>
        <?php
          } 
          ?>
        <?php
        }
        ?>
      </select>
      <label for="" class=" form-label">Product Name</label>
      <input type="text" class="form-control" name="product_name"
        value="<?= (isset($_GET['id'])) ? $rowProduct['product_name'] : "" ?>" required>

      <div class="my-2">
        <?php
        if (isset($_GET['id'])) {
        ?>
        <img src="assets/img/<?= $rowProduct['product_photo'] ?>" width="120" alt="">
        <?php
        }
        ?>
      </div>

      <label for="" class=" form-label">Image</label>
      <input type="file" class="form-control" name="product_photo"
        value="<?= (isset($_GET['id'])) ? $rowProduct['product_photo'] : "" ?>">

      <label for="" class=" form-label">Price</label>
      <input type="number" class="form-control" name="product_price"
        value="<?= (isset($_GET['id'])) ? $rowProduct['product_price'] : "" ?>">

      <label for="" class=" form-label">Stock</label>
      <input type="number" class="form-control" name="qty"
        value="<?= (isset($_GET['id'])) ? $rowProduct['qty'] : "" ?>">

      <label for="" class="form-label">Description</label>
      <textarea name="product_desc" class="form-control" cols="30"
        rows="5"><?= (isset($_GET['id'])) ? $rowProduct['product_desc'] : "" ?></textarea>

      <label for="" class="form-label">Status Product</label>

      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" role="switch" name="is_active"
          <?= (isset($_GET['id']) && $rowProduct['is_active'] == 1) ? 'checked' : '' ?>>
        <label class="form-check-label" for="switchCheckChecked">Checked switch checkbox input</label>
      </div>
      <button type=" submit" class="btn btn-primary btn-sm mt-3"
        name="<?= (isset($_GET['id'])) ? 'edit' : 'add' ?>"><?= (isset($_GET['id'])) ? 'EDIT' : 'ADD' ?>
      </button>
    </form>
  </div>
</div>