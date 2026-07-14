<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "123") {

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    } else {

        $error = "Username atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login PLN Monitoring</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:url("assets/images/plnbg.jpg") no-repeat center center;
    background-size:cover;

    position:relative;

}

/* Overlay */

body::before{

    content:"";

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:rgba(0,0,0,.45);

}

/* Card Login */

.login-box{

    position:relative;
    z-index:2;

    width:380px;

    background:rgba(255,255,255,.95);

    padding:35px;

    border-radius:12px;

    box-shadow:0 15px 40px rgba(0,0,0,.35);

    text-align:center;

}

/* Logo */

.logo{

    width:80px;
    margin-bottom:15px;

}

h2{

    color:#0056b3;
    margin-bottom:5px;

}

.subtitle{

    color:#666;
    font-size:14px;
    margin-bottom:25px;

}

input{

    width:100%;

    padding:12px;

    margin-bottom:15px;

    border:1px solid #ccc;

    border-radius:6px;

    font-size:15px;

}

input:focus{

    outline:none;
    border-color:#0056b3;

}

button{

    width:100%;

    padding:12px;

    background:#0056b3;

    color:white;

    border:none;

    border-radius:6px;

    cursor:pointer;

    font-size:15px;

    transition:.3s;

}

button:hover{

    background:#003d80;

}

.error{

    background:#ffe5e5;

    color:#c40000;

    padding:10px;

    border-radius:6px;

    margin-bottom:15px;

}

.footer{

    margin-top:20px;

    font-size:12px;

    color:#666;

}

</style>

</head>

<body>

<div class="login-box">

    <img src="assets/images/plnlogo.png" class="logo" alt="Logo PLN">

    <h2>PLN Monitoring</h2>

    <div class="subtitle">
        Sistem Kelayakan & Kontrol Armada
    </div>

    <?php if($error!=""){ ?>

        <div class="error">
            <?= $error ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">
            LOGIN
        </button>

    </form>

    <div class="footer">
        © <?= date('Y') ?> PLN UID S2JB
    </div>

</div>

</body>
</html>