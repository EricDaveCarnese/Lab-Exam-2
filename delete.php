<?php
session_start();
include('components/pdo.php');

if(isset($_POST['delete_btn'])){
    $products = $_POST['delete_btn'];

    try{
        $query = "DELETE FROM products WHERE id=?";
        $stmt = $sql->prepare($query);
        $stmt->execute([$products]);

        if($stmt){
            $_SESSION['message'] = "Deleted Successfully!";
            header('Location: index.php');
            exit();
        }else{
            $_SESSION['message'] = "Failed to Delete!";
            header('Location: index.php');
            exit();
        }
    }catch(PDOException $e){
        echo $e->getMessage();
    }
}

?>