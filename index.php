<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hemocare Login</title>

    <style>
        body{
            font-family: Arial;
            background:#FFD1DC;
            text-align:center;
            margin-top:100px;
        }

        .container{
            width:350px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
        }

        input{
            width:90%;
            padding:10px;
            margin:10px;
        }

        button{
            padding:10px 20px;
            background:#FF1493;
            color:white;
            border:none;
            cursor:pointer;
        }

        .password-container{
            position:relative;
        }

        .eye{
            position:absolute;
            right:25px;
            top:20px;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hemocare Login</h2>

    <form action="login.php" method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="eye" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Login</button>

    </form>
</div>

<script>
function togglePassword(){
    let pass=document.getElementById("password");

    if(pass.type==="password"){
        pass.type="text";
    }else{
        pass.type="password";
    }
}
</script>

</body>
</html>