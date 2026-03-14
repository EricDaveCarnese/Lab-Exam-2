<?php
include('components/pdo.php');

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body class="bg-secondary">
    <div class="container justify-content-center d-flex align-items-center vh-100">
        <div class="row justify-content-center w-100">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h2>View Product
                            <a href="add.php" class="btn btn-primary float-end">Add Product</a>
                        </h2>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-12 d-flex justify-content-center">
                                <table class="table table-bordered table-striped ">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Product Name</th>
                                            <th>Product Type</th>
                                            <th>Brand</th>
                                            <th>Description</th>
                                            <th>Picture</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $query = "SELECT products.*, product_types.type_name, brands.brand_name
                                                        FROM products
                                                        JOIN product_types ON products.product_type_id = product_types.id
                                                        JOIN brands ON products.brand_id = brands.id
                                                        ORDER BY products.id ASC";
                                            $stmt = $sql->prepare($query);
                                            $stmt->execute();

                                            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                            if($result){
                                                $i = 1;
                                                foreach($result as $row){
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i++ ?></td>
                                                            <td><?php echo $row['product_name']; ?></td>
                                                            <td><?php echo $row['product_type_id']; ?></td> 
                                                            <td><?php echo $row['brand_name']; ?></td>
                                                            <td><?php echo $row['description']; ?></td>
                                                            <td> 
                                                                <img src="photos/<?php echo $row['picture']; ?>" style="width: 50px; height: 50px; object-fit; cover;">
                                                            </td>
                                                            <td><?php echo $row['created_at'] ?></td>
                                                            <td><?php echo $row['updated_at'] ?></td>
                                                            <td>
                                                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                                                                <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                                    <button type="submit" class="btn btn-danger" name="delete_btn" value="<?php echo $row['id'] ?>">Delete</button>
                                                                </form>
                                                            </td>
                                                        </tr>    
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>