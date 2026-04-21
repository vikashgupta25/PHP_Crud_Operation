<?php
    include('connect.php');

    $id = $_GET['updateid'];

    $query = "SELECT * FROM CRUD WHERE id=$id";
    $data = mysqli_query($conn,$query);
    $row = mysqli_fetch_assoc($data);
        $id = $row['id'];
        $name = $row['name'];
        $email = $row['email'];
        $mobile = $row['mobile'];
        $password = $row['password'];

    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $password = $_POST['password'];

        $query = "UPDATE CRUD SET id = $id, name = '$name', email = '$email', mobile = '$mobile', password = '$password' where id= $id";
            $data = mysqli_query($conn,$query);
            if($data){
                //echo "Updated Successfully...!!";
                header('location:display.php');
            }
            else{
                echo "Insertion Failed...!!";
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
        <input type="text" class="form-control" placeholder="Enter Your Name" name="name" value="<?php echo $name; ?>">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control" placeholder="Enter Your Email" name="email" value="<?php echo $email; ?>">
    </div>

    <div class="form-group">
        <label>Mobile</label>
        <input type="text" class="form-control" placeholder="Enter Your Mobile Number" name="mobile" value="<?php echo $mobile ?>">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" placeholder="Enter Your Password" name="password" value="<?php echo $password ?>">
    </div>

    <button type="submit" class="btn btn-primary" name="submit">Update</button>
    </form>
        </div>

    
</body>
</html>