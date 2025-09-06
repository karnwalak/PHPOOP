<!doctype html>
<html lang="en">
<?php // 
?>
<?php
  include('../layout/head.php');
  include('../config/config.php');
  include_once('../controller/AuthenticationController.php');
  include_once('../controller/ProductController.php');
?>

<body>
  <section>
    <?php include('../layout/nav.php') ?>
  </section>

  <section>
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-10">
          <div class="card">
            <div class="card-header">
              Products
              <div class="card-tool d-flex float-end">
                <a href="create.php" class="btn btn-primary">Create</a>
              </div>
            </div>
            <div class="card-body">
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Price</th>
                    <th scope="col">Stock Quantity</th>
                    <th scope="col">Category</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                   $data = new ProductController;
                   $products = $data->getData();
                   foreach ($products as $product){ ?>
                    <tr>
                      <th scope="row"><?php echo $product['id']; ?></th>
                      <td><?php echo $product['product_name']; ?></td>
                      <td><?php echo $product['description']; ?></td>
                      <td><?php echo $product['price']; ?></td>
                      <td><?php echo $product['stock_quantity']; ?></td>
                      <td><?php echo $product['category']; ?></td>
                      <td>
                        <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-success">Edit</a>
                        <a href="delete.php?id=<?php echo $product['id']; ?>" class="btn btn-danger">Delete</a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Optional JavaScript; choose one of the two! -->
  <?php include('../layout/footer.php') ?>
</body>

</html>