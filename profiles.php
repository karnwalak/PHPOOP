<!doctype html>
<html lang="en">
<?php //include('config/config.php') 
?>
<?php
include('layout/head.php');
include('code/authentication.php');
include_once('controller/AuthenticationController.php');

?>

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
              Profiles
            </div>
            <div class="card-body">
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row">1</th>
                    <td>Akshay Kumar Karnwal</td>
                    <td>karnwalakshay7@gmail.com</td>
                    <td>
                      <a href="http://" class="btn btn-success">Edit</a>
                      <a href="http://" class="btn btn-danger">Delete</a>
                    </td>
                  </tr>
                </tbody>
              </table>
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