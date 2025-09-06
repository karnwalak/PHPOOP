<!doctype html>
<html lang="en">
<?php //include('config/config.php') ?>
<?php include('layout/head.php') ?>
<?php include('code/authentication.php') ?>

<body>
  <section>
    <?php include('layout/nav.php') ?>
  </section>

  <section>
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-10">
          <div class="card">
            <div class="card-header">
              Registration Form
            </div>
            <div class="card-body">
              <form action="" method="post">
                <span class="text-danger">
                  <?php include('message.php') ?>
                </span>
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="name" name="name">
                  <span class="text-danger name_error">

                  </span>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email">
                  <span class="text-danger email_error">

                  </span>
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" class="form-control" id="password" name="password">
                  <span class="text-danger password_error">

                  </span>
                </div>
                <div class="mb-3">
                  <label for="confirm_password" class="form-label">Confirm Password</label>
                  <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                </div>
                <div class="mb-3">
                  <button type="submit" name="register_button" class="btn btn-primary">Register</button>
                  <p>Already have an account! <a href="<?= base_url('login.php') ?>">Login here!</a></p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Optional JavaScript; choose one of the two! -->
  <?php include('layout/footer.php') ?>
</body>

</html>