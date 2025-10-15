
<?php

include 'connect.php';

if(isset ($_POST['submit'])){

    $_name = $_POST['Name'];
    $_email = $_POST['email'];
    $_pasword = $_POST['pasword'];
    $_cpasword = $_POST['cpasword'];
    $_phone = $_POST['phone'];

$sql = "INSERT INTO `crudcontent`(`id`, `name`, `email`, `password`, `cpassword`, `phone`) VALUES ('',' $_name','$_email ',' $_pasword',' $_cpasword','$_phone')";

$result=mysqli_query($conn,$sql);
if($result){
    header('location:crud.php');
  
}
else{  die("Connection failed: " . $conn->connect_error);}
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
    <label for="input" class="form-label">Name</label><input type="text" class="form-control"name="Name" >
    <label for="inputpassword" class="form-label">pasword</label>    <input type="varchar" class="form-control"name="pasword" >
    <label for="confirmpassword" class="form-label">confirm pasword</label>    <input type="varchar" class="form-control"name="cpasword" >
    <label for="exampleInputEmail1" class="form-label">Email address</label>    <input type="email"name="email" class="form-control" id="input" aria-describedby="emailHelp">
    <label for="input" class="form-label">phone No</label>    <input type="number"class="form-control" name="phone" >


</div>
  <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
  </div>
</form>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>
</html>