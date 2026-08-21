<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carbondb"; 
$conn ="";
try{
$conn =  mysqli_connect($servername, $username, $password, $dbname);

}
catch(mysqli_sql_exception){
 echo "Connection faild"; 

}


$username = "";
$password = "";

if (isset($_POST['enter'])) {
    
    if(isset($_POST['user']) && isset($_POST['pass'])) {
        $username = $_POST['user'];
        
        $password = $_POST['pass'];

        $sql = "INSERT INTO carbons (user_name, passwordc) VALUES ('$username', '$password')";
        mysqli_query($conn, $sql);
        header("Location: hello.php");
        
    }
    
} 
elseif (isset($_POST['enter2'])) {
    
    if(isset($_POST['user']) && isset($_POST['pass'])) {
        $username = $_POST['user'];
        $password = $_POST['pass'];

        $sql = "select * from carbons where passwordc = '$password'";
        $stroredpass = mysqli_query($conn, $sql);
       $passrow = mysqli_fetch_assoc($stroredpass);

       
        $sql = "select * from carbons where user_name = '$username'";
        $storeduser = mysqli_query($conn, $sql);
       $userrow = mysqli_fetch_assoc($storeduser);



        if (isset($passrow['passwordc']) && isset($userrow['user_name']) ){

            if ($password ==$passrow['passwordc'] && $username ==$userrow['user_name']  ){
             header("Location: http://localhost/hi.php");
            }  
            else{
                header("Location: index.php");
            }
        }
      
        
        
       
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pho</title>
    <link rel="stylesheet" href="phocss.css">
</head>
<body>

<div class="log_div">
    <form action="index.php" method="POST">
    <input class="if" type="text" name="user" placeholder="username">
    <input class="if "type="password" name="pass" placeholder="password">
    <input class="sub_button" type="submit" name="enter"  value="sign in">
    <input class="sub_button" type="submit" name="enter2"  value="log in">
</form>

</div>

</body>
</html>


