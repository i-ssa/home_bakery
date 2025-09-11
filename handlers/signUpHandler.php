<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['signUp'])){
        $fullname = $_POST["fullname"];
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $cpassword = $_POST["cpassword"];
    }
}
