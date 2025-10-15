<?php
include 'connect.php';

// Check if updateid parameter exists before using it
if(isset($_GET['updateid']) && !empty($_GET['updateid'])) {
    $id = $_GET['updateid'];
    
    // Validate that id is numeric
    if(!is_numeric($id)) {
        die("Invalid ID format");
    }

    // Fix 1: Use proper SQL syntax
    $sql = "SELECT * FROM `crudcontent` WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    // Fix 2: Check if query was successful and row exists
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $phone = $row['phone'];
    } else {
        die("Record not found!");
    }
} else {
    die("No ID specified for update!");
}

// Fix 3: Check for the correct button name 'update'
if(isset($_POST['update'])) {
    
    $name = $_POST['Name'];
    $email = $_POST['email'];
    $password = $_POST['pasword'];
    $phone = $_POST['phone'];

    // Fix 4: Correct SQL syntax - remove quotes from table name, fix spacing
    $sql = "UPDATE `crudcontent` SET name='$name', email='$email', password='$password', phone='$phone' WHERE id=$id";

    $result = mysqli_query($conn, $sql);
    if($result) {
        header('location:crud.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>