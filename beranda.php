<h1>Selamat Datang di Web Pusinfolahta Mabes TNI 2026</h1>
<br>
<form action="" method="post">
    <input type="submit" name="logout" value="Logout">
</form>

<?php
if(isset($_POST['logout'])){
    header('location:lat5-login.php');
}
?>