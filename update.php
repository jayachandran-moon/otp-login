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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <form method="POST" >

    
  <div class="container-fluid">
    <div class="mb-3">
    <label for="input" class="form-label">Name</label><input type="text" class="form-control"name="Name" value=<?php echo $name ;?>>
    <label for="inputpassword" class="form-label">pasword</label>    <input type="varchar" class="form-control"name="pasword"value=<?php echo $password ;?> >
    <label for="exampleInputEmail1" class="form-label">Email address</label>    <input type="email"name="email" class="form-control" id="input" aria-describedby="emailHelp"value=<?php echo $email ;?>>
    <label for="input" class="form-label">phone No</label>    <input type="number"class="form-control" name="phone" value=<?php echo $phone ;?>>


</div>
  <button type="submit"  name="update" class="btn btn-primary">update</button>
  </div>
</form>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>
</html>