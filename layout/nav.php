<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>">PHP OOPS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <div class="justify-content-end d-flex">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if (!isset($_SESSION['isLogin'])) { ?>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="<?= base_url('login.php') ?>">Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('register.php') ?>">Register</a>
            </li>
          <?php } else { ?>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="<?= base_url('index.php') ?>">User List</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="<?= base_url('product/index.php') ?>">Products</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('profiles.php') ?>">Profile</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= isset($_SESSION['name']) ? $_SESSION['name'] : '' ?>
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li class="nav-item">
                  <form action="" method="post">
                    <button type="submit" class="btn" name="logout_button">Logout (<?= isset($_SESSION['name']) ? $_SESSION['name'] : '' ?>)</button>
                  </form>
                </li>
              </ul>
            </li>

          <?php } ?>
        </ul>
      </div>
    </div>
  </div>
</nav>