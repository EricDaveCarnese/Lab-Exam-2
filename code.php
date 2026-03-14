<?php
session_start();
include('components/pdo.php');

//Edit Product
if(isset($_POST['edit_product_btn'])){

    $product_id = $_POST['product_id']; 
    $product_name = $_POST['product_name'];
    $brand_id = $_POST['brand_id'];
    $product_type_id = $_POST['product_type_id'];
    $description = $_POST['description'];

    $old_picture = $_POST['old_picture'];
    $new_picture = $_FILES['picture']['name'];

    if($new_picture != ""){
        $extension = pathinfo($new_picture, PATHINFO_EXTENSION);
        $update_filename = $new_picture;
        move_uploaded_file($_FILES['picture']['tmp_name'], "photos/" . $new_picture);

        if(file_exists("photos/" . $old_picture) && $old_picture != ""){
            unlink("photos/" . $old_picture);
        }
    }else{
        $update_filename = $old_picture;
    }

    try{

        $query = "UPDATE products 
                  SET product_name=:product_name, brand_id=:brand_id, product_type_id=:product_type_id,
                      description=:description, picture=:picture WHERE id=:id LIMIT 1";

        $stmt = $sql->prepare($query);

        $data = [
            ':product_name' => $product_name,
            ':brand_id' => $brand_id,
            ':product_type_id' => $product_type_id,
            ':description' => $description,
            ':picture' => $update_filename,
            ':id' => $_POST['product_id']
        ];

        $query_execute = $stmt->execute($data);

        if($query_execute){
            $_SESSION['message'] = "Updated Successfully!";
            header('Location: index.php');
            exit();
        }else{
            $_SESSION['message'] = "Failed to Update!";
            header('Location: edit.php?');
            exit();
        }

    }catch(PDOException $e){
        echo $e->getMessage();
    }
}


//Add Product
if(isset($_POST['add_product_btn'])){

    $product_type_id = $_POST['product_type_id'];
    $brand_id = $_POST['brand_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];

    $picture = $_FILES['picture']['name'];
    $tmp = $_FILES['picture']['tmp_name'];

    $folder = "photos/". $picture;
    move_uploaded_file($tmp, $folder);

    $query = "INSERT INTO products (product_name, brand_id, product_type_id, description, picture)
                            VALUES(:product_name, :brand_id, :product_type_id, :description, :picture)";
    $stmt = $sql->prepare($query);

    $data = [
        ':product_name' => $product_name,
        ':brand_id' => $brand_id,
        ':product_type_id' => $product_type_id,
        ':description' => $description,
        ':picture' => $picture
    ];

    $query_execute = $stmt->execute($data);

    if($query_execute){
        $_SESSION['message'] = "Added Successfully!";
        header('Location: add.php');
        exit();
    }else{
        $_SESSION['message'] = "Failed to Add";
        header('Location: add.php');
        exit();
    }
}

?>