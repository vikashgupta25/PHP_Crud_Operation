<?php
    include('connect.php');

    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $password = $_POST['password'];

        if($name!= "" && $email!= "" && $mobile!= "" && $password!= ""){
            $query = "INSERT INTO `crud` VALUES('','$name','$email','$mobile','$password');";
            $data = mysqli_query($conn,$query);
            if($data){
                //echo "Data Inserted Successfully...!!";
                header('location:display.php');
            }
            else{
                echo "Insertion Failed...!!";
            }
        }
    }
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

    <title>Crud Operation</title>
</head>
<body>
    <div class="container my-5">
    <form method="POST">
    <div class="form-group">
        <label>Name</label>
        <input type="text" class="form-control" placeholder="Enter Your Name" name="name">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control" placeholder="Enter Your Email" name="email">
    </div>

    <div class="form-group">
        <label>Mobile</label>
        <input type="text" class="form-control" placeholder="Enter Your Mobile Number" name="mobile">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" placeholder="Enter Your Password" name="password">
    </div>

    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
    </form>
        </div   >

    
</body>
</html>