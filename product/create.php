<!doctype html>
<html lang="en">
<?php // 
?>
<?php
include('../layout/head.php');
include('../config/config.php');
include('../code/product_code.php');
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
              Create Product
            </div>
            <div class="card-body">
              <form action="" method="post" enctype="multipart/form-data">
                <span class="text-danger">
                  <?php include('../message.php') ?>
                </span>
                <div class="row">
                  <div class="mb-3 col-6 col-md-6">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="product_name" name="product_name">
                    <span class="text-danger product_name_error">

                    </span>
                  </div>
                  <div class="mb-3 col-6 col-md-6">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" class="form-control" id="price" name="price">
                    <span class="text-danger price_error">

                    </span>
                  </div>
                  <div class="mb-3 col-6 col-md-6">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="text" class="form-control" id="stock" name="stock">
                    <span class="text-danger stock_error">

                    </span>
                  </div>
                  <div class="mb-3 col-6 col-md-6">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-control" id="category" name="category">
                      <option value="">Select</option>
                      <option value="Category A">Category A</option>
                      <option value="Category B">Category B</option>
                      <option value="Category C">Category C</option>
                    </select>
                    <span class="text-danger category_error">

                    </span>
                  </div>
                  <div class="mb-3 col-6 col-md-6">
                    <label for="image_one" class="form-label">Image One</label>
                    <input type="file" class="form-control" id="image_one" name="image_one">
                    <span class="text-danger image_one_error">

                    </span>
                  </div>
                  <div class="mb-3 col-6 col-md-6">
                    <label for="image_two" class="form-label">Image Two</label>
                    <input type="file" class="form-control" id="image_two" name="image_two">
                    <span class="text-danger image_two_error">

                    </span>
                  </div>
                  <div class="mb-3 col-12 col-md-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" cols="30" rows="5"></textarea>
                  </div>
                  <div class="mb-3 col-12 col-md-12">
                    <button type="submit" name="product_add_button" class="btn btn-success">Submit</button>
                  </div>
                </div>
              </form>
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