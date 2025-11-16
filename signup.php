
<?php require_once "1)config.php"; ?>

<?php
$username= $_POST["username"];
$pw = $_POST['password'];
$hash = password_hash($pw, PASSWORD_DEFAULT);

$query ="insert into login(username, password)
        values('$username', '$password')";


mysqli_query($connection, $query);
echo '<script> 
alert ("Your Sign Up Was Successful")
window.location.replace("login.html");
</script>';

?>