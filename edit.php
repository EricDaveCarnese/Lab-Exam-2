<?php
include('components/pdo.php');


if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $query ="SELECT * FROM products WHERE id=:id LIMIT 1";
    $stmt = $sql->prepare($query);
    $stmt->bindParam('id', $id);
    $stmt->execute();

    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    
</head>
<body class="bg-secondary">
    <div class="container justify-content-center d-flex align-items-center vh-100">
        <div class="row justify-content-center w-100">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h2>Edit Product
                            <a href="index.php" class="btn btn-dark float-end">Back</a>
                        </h2>
                    </div>

                    <?php if(isset($_SESSION['message'])):
                         ?> <h4 class="alert alert-success"><?php echo $_SESSION['message'] ?></h4>
                    <?php unset($_SESSION['message']);
                        endif; ?>
                        
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-md-10">
                                    <form action="code.php" method="POST" enctype="multipart/form-data">

                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="old_picture" value="<?php echo $product['picture']; ?>">

                                        <div class="mb-3">
                                            <label>Product Name</label>
                                            <input type="text" name="product_name" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label>Product Type</label>
                                            <select name="product_type_id" class="form-control" required>
                                                <option value="">--Select Type--</option>
                                                <option value="1">Electronics</option>
                                                <option value="2">Food</option>
                                                <option value="3">Clothing</option>
                                                <option value="4">School Supplies</option>
                                                <option value="5">Furniture</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Brand</label>
                                            <select name="brand_id" class="form-control" required>
                                                <option value="">--Select Brand--</option>
                                                <option value="1">Acer</option>
                                                <option value="2">Asus</option>
                                                <option value="3">Logitech</option>
                                                <option value="4">Samsung</option>
                                                <option value="5">Nestle</option>
                                                <option value="6">Del Monte</option>
                                                <option value="7">Oishi</option>
                                                <option value="8">Penshoppe</option>
                                                <option value="9">Bench</option>
                                                <option value="10">Faber-Castell</option>
                                                <option value="11">Dong-A</option>
                                                <option value="12">Ikea</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Description</label>
                                            <input type="text" name="description" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label>Picture</label>
                                            <input type="file" name="picture" class="form-control">
                                        </div>
                                        <div class="mb-3 text-center">
                                            <button type="submit" name="edit_product_btn" class="btn btn-primary">Edit Product</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>