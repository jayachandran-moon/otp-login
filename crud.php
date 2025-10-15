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
         <style>a {
  text-decoration: none;
}</style>
 </head>

 <body>
    
 <div class="container mt-3">

         <button type="submit" name="submit" class="btn btn-primary"><a href="user.php" style="textdecoration:none"
                 class="text-white">create User</a></button>
         <table class="table mt-3">
             <thead>
                 <tr>
                     <th scope="col">Sl No</th>
                     <th scope="col">name</th>
                     <th scope="col">password</th>
                     <th scope="col">email</th>
                     <th scope="col">phone</th>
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
        $password=$row['password'];
        $phone=$row['phone'];
        echo '
        <tr>
      <td>'.$id.'</td>
      <td>'.$name.'</td>
      <td>'. $password.'</td>
      <td>'.  $email.'</td>
      <td>'. $phone.'</td>
      
      <td>
<button type="submit"  name="update" class="btn btn-primary"><a href="update1.php?updateid='.$id.'"class="text-white">update</a></button>
<button type="submit"  name="submit" class="btn btn-danger"><a href="delete.php?deleteid='.$id.'"class="text-white">delete</a></button></td>
    </tr> ';
    
      }
    
    // echo $row['name']; 
  }
 
  ?>
             </tbody>
         </table>

     </div>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
         integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
     </script>
 </body>

 </html>