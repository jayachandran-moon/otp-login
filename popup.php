<?php
include 'connect.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
    a {
        text-decoration: none;
    }
    </style>
</head>

<body>

    <div class="container mt-4">
        <div class="d-flex  justify-content-between align-items-center mb-4">
            <h2>Jayachandran's<br> Management System</h2>
        <button type="submit" name="submit" class="btn btn-primary"data-bs-toggle="modal"data-bs-target="#createUserModal" >create User
        </button>
</div>

<!-- user diaplay table-->

        <table class="table table-striped table-hover">
            <thead class="table-secondary">
                <tr>
                    <th scope="col">Sl No</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                     <th scope="col" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">


                <?php 
                     $sql="SELECT * FROM `crudcontent`";
                        $result=mysqli_query($conn,$sql);
                     if($result){

                        while($row=mysqli_fetch_assoc($result)){
                        $id=$row['id'];
                        $name=$row['name'];
                        $email=$row['email'];
                        $phone=$row['phone'];
                        echo '
                        <tr>
                                <td>'.$id.'</td>
                                <td>'.$name.'</td>
                                <td>'.  $email.'</td>
                                <td>'. $phone.'</td>
                                
                                <td>
                                    <button type="submit"  name="update" class="btn btn-primary">'.$id.'>update</button>
                                    <button type="submit"  name="submit" class="btn btn-danger"><a href="delete.php?deleteid='.$id.'"class="text-white">delete</a></button></td>
                        </tr> ';
                    
            }
    
  }
 
  ?>
            </tbody>
        </table>

    </div>

<!-- //user php -->
 <?php


if(isset ($_POST['submit'])){

    $_name = $_POST['Name'];
    $_email = $_POST['email'];
    $_pasword = $_POST['pasword'];
    $_cpasword = $_POST['cpasword'];
    $_phone = $_POST['phone'];

$sql = "INSERT INTO `crudcontent`(`id`, `name`, `email`, `password`, `cpassword`, `phone`) VALUES ('',' $_name','$_email ',' $_pasword',' $_cpasword','$_phone')";

$result=mysqli_query($conn,$sql);
if(!$result){
     die("Connection failed: " . $conn->connect_error);
  
}
}
?>

<form method="POST"  >

    
    <div class="container-fluid">
    <div class="mb-3">
    <label for="input" class="form-label">Name</label><input type="text" class="form-control"name="Name" >
    <label for="inputpassword" class="form-label">pasword</label>    <input type="varchar" class="form-control"name="pasword" >
    <label for="confirmpassword" class="form-label">confirm pasword</label>    <input type="varchar" class="form-control"name="cpasword" >
    <label for="exampleInputEmail1" class="form-label">Email address</label>    <input type="email"name="email" class="form-control" id="input" aria-describedby="emailHelp">
    <label for="input" class="form-label">phone No</label>    <input type="number"class="form-control" name="phone" >


</div>
  <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
  </div>
</form>


<!-- update php source file -->

<?php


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



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>