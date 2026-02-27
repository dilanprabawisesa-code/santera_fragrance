<?php
session_start();

if(isset($_POST['username'])){
    if($_POST['username'] == "admin" && $_POST['password'] == "123"){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<style>
body{font-family:Arial;background:#fff8f2;text-align:center;padding-top:100px;}
.box{background:white;padding:30px;display:inline-block;border-radius:8px;}
input{padding:8px;margin:5px;width:200px;}
button{background:#ff7a00;color:white;border:none;padding:8px 12px;}
</style>
</head>
<body>

<div class="box">
<h2>Login Admin</h2>
<form method="POST">
<input name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit">Login</button>
</form>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>

</body>
</html>