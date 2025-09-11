<?php 
    class forms{
        public function signUP(){
    
?>

<form action="../handlers/signUpHandler.php" method="post">
    <h1>SIGN UP</h1>
    <h3>Kindly fill in your details below</h3>

    <input type="text" name="fullname" placeholder="Full Name" required>
    <br><br>
    <input type="text" name="username" placeholder="Username" required>
    <br><br>
    <input type="email" name="email" placeholder="Email" required>
    <br><br>
    <input type="password" name="password" placeholder="Password" required>
    <br><br>
    <input type="password" name="cpassword" placeholder="Confirm Password" required>
    <br><br>
    <?php $this->submitButton('Sign Up','signUp');?><a href="signIn.php">Already have an account? Sign In</a>
    <br><br>

</form>

<?php
    }

    private function submitButton($value, $name){
?>
<button type="submit" name='<?php echo $name; ?>'><?php echo $value; ?></button>
<?php
    }

    public function signIn(){

    
?>
<form action="" method="post">
    <input type="text" name="username" placeholder="Username" required>
    <br><br>
    <input type="password" name="password" placeholder="Password" required>
    <br><br>
    <?php $this->submitButton('Sign In','signIn');?><a href="signUp.php">Don't have an account? Sign Up</a>

</form>

<?php
    }
}
?>