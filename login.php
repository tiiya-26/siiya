<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Royal Login</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(-45deg,#ff9ad5,#c471f5,#12c2e9,#f64f59);
    background-size:400% 400%;
    animation:gradientMove 12s ease infinite;
}

@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.login-card{
    width:350px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(20px);
    box-shadow:0 0 40px rgba(255,255,255,0.4);
    text-align:center;
    color:white;
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.login-card h2{
    margin-bottom:25px;
    text-shadow:0 0 10px white;
}

.input-group{
    margin:15px 0;
}

input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:20px;
    outline:none;
    text-align:center;
    font-size:14px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:25px;
    background:white;
    color:#c471f5;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 0 20px white;
}

.error{
    color:#ffdddd;
    margin-top:10px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="login-card">
    <h2>👑 Royal Access 👑</h2>

    <form method="POST" action="index.php">
        <div class="input-group">
            <input type="text" name="username" placeholder="ชื่อเจ้าหญิง" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="รหัสผ่าน" required>
        </div>

        <button type="submit">เข้าสู่โลกแห่งความสำเร็จ ✨</button>
    </form>

</div>

</body>
</html>