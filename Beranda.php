<h1>Selamat Datang di Web Pusinfolahta TNI 2026</h1>
<br>
<form action="" meethod="post">
    <input type="submit" name="login" value="logout">
</form>

<?php
if(isset($_POST['logout'])){
    header('location: Lat5-login.php');
}

?>
