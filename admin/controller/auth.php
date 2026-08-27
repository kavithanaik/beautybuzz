<?php
include '../../config.php';
$admin= new Admin();



if(isset($_POST['login'])){

    $email = $_POST['aemail'];
    $pass = $_POST['apass'];

    $checkemail=$admin->ret("SELECT * FROM `admin` WHERE `a_email`='$email'");
    $count=$checkemail->rowCount();


    if($count>0){
        $profile=$checkemail->fetch(PDO::FETCH_ASSOC);
       if(password_verify($pass,$profile['a_pass'])){
        $aid=$profile['a_id'];
        $_SESSION['a_id']=$aid;
        echo "
        <script>
        alert('Login successfull');
        window.location.href='../index.php';
        </script>
        ";  
    }else{
        echo "
        <script>
        alert('Login Failed');
        window.location.href='../login.php';
        </script>
        ";  
    }
    }else{
        
        echo "
        <script>
        alert('Login Failed');
        window.location.href='../login.php';
        </script>
        ";  
       
       }
}



?>