<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ACLC ONLINE | Sign-up</title>
    <link rel="icon" href="../../image/unnamed.png" href="logo.png">
    <style>
        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: url(../image/cleaned-background-1.png) no-repeat center center/cover ;
    background-attachment: fixed;
}
.box{
    width: 350px;
    padding: 40px;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    text-align:center;
    color:#fff
}

.box h2{
    margin-bottom:20px;
    font-size: 28px;
    color: #fff;
    font-weight: 600;
}
.input-box input[type="text"],
.input-box input[type="email"],
.input-box input[type="password"] {
  width: 100%;
  padding: 12px 15px;
  margin: 10px 0;
  border: none;
  border-radius: 10px;
  outline: none;
  font-size: 16px;
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
}
.input-box input::placeholder{
    color: rgba(255, 255, 255, 0.7);
}
.button{
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: #fff;
    font-size : 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3 ease;
}
.button:hover {
    background: linear-gradient(135deg, #1cc88a, #4e73df);
    transform: scale(1.05);
}
.links a{
    display: inline-block;
    margin-top: 12px;
    font-size: 14px;
    color: #ffffff;
    text-decoration: none;
    transition: color 0.3s ease;
}
.links a:hover{
    color: #00c6ff;
    text-decoration: underline;
}
    </style>
</head>
<body>
    <div class="box">
        <div class="title">
            <h2>SIGN UP</h2>
            <hr/>
            <form method="post" action="../host/registercon.php">
            <div class="input-box">
                <input required type="text" placeholder="Username" name="username" minlength="5" maxlength="20" pattern=".{5,20}" title="Username must be 5-20 characters long.">
            </div>
            <div class="input-box">
                <input required type="email" placeholder="Email" name="email">
            </div>
            <div class="input-box">
                <input required type="password" placeholder="Password" name="password" minlength="8" maxlength="20" pattern=".{8,20}" title="Password must be 8-20 characters long.">
            </div>
            <input type="submit" class="button" placeholder="Submit">
        </form>
        <div class="links">
            <a href="../login-page/index.php">Already have an account?</a>
            |
            <a href="../login-page/index.php">Sign in</a>
        </div>
    </div>
</body>
</html>