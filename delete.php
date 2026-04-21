<?php
    include('connect.php');

    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];

        $query = "DELETE FROM CRUD WHERE id = $id";
        $data = mysqli_query($conn,$query);
        if($data){
            //echo "Delete Successfully...!!";
            header('location:display.php');
        }
        else{
            echo "deletion Failed...!!";
        }
    }
?>