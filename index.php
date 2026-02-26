<?php
session_start();
session_regenerate_id();
include "inc/function.php";
include "config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = $_POST['email'];
  $password = sha1($_POST['password']);

  // $users = [[
  //   'nama_user' => 'Admin',
  //   'email' => 'admin12@gmail.com',
  //   'password' => 'admin12'
  // ], [
  //   'nama_user' => 'User',
  //   'email' => 'user1@gmail.com',
  //   'password' => '123456'
  // ]];
  $login = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
  $loginUser = mysqli_fetch_assoc($login);

  // foreach ($users as $user) {
  if ($email == $loginUser['email'] && $password == $loginUser['password']) {
    // echo "Sukses Login";
    $_SESSION['USERNAME'] = $loginUser['name'];
    $login_success = true;
    header("location:main.php?page=dashboard");
    die;
  } else {
    // echo "Gagal Login";
    header("location:index.php?status=failed");
  }
}
// }
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Log In</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

<body class="bg-light">
  <!-- 12 grid -->
  <!-- <div class="col-sm"></div>
    <div class="col-md"></div>
    <div class="col-lg"></div>
    <div class="col-xxl"></div> -->
  <!-- <div class="row">
      <div class="col-12 col-md-6 bg-warning">Kolom 1</div>
      <div class="col-12 col-md-6 bg-primary">Kolom 2</div>
    </div> -->

  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow">
          <div class="card-body">
            <h4 style="text-align: center;">Log In</h4>

            <form action="" method="POST">
              <?php statusLogin(); ?>
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                  aria-describedby="emailHelp" />
                <div id="emailHelp" class="form-text">
                  We'll never share your email with anyone else.
                </div>
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1" />
              </div>
              <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="exampleCheck1" />
                <label class="form-check-label" for="exampleCheck1">Check me out</label>
              </div>
              <button type="submit" class="btn btn-primary w-100">
                Log In
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
  </script>
</body>

</html>