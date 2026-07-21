<?php
session_start();
if(!$_SESSION['usersesi']){
    header('location:lat6-sesion.php');
}

?>

<h1>Selamat Datang di Web Pusinfolahta Mabes TNI 2026</h1>
<h2>anda login sebagai <mark><?= $_SESSION['usersesi'];?></mark></h2>
<br>
<form action="" method="post">
    <input type="submit" name="logout" value="Logout">
</form>

<?php
if(isset($_POST['logout'])){
    header('location:lat6-sesion.php');
}
?>