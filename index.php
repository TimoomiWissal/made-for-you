<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Made For You - Login</title>
    <link rel="stylesheet" href="C:\Users\21696\Desktop\MADE FOR YOU\styles.css">
</head>
<body>



<div class="login-box">
    
    <h2>Welcome to Made For You</h2>
    <p style="color: #6B2D5C; margin-bottom: 30px;">Sign in with your email</p>
    
    <form name="form1" action="connection.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="mail" placeholder="your.email@example.com" style="text-align: center;margin-bottom: 10px;">
            
            <label>password</label>
            <input  type="password" name="pwd" placeholder="*********" style="text-align: center;">
        </div>
        
        
        <br>
        <div >
            <input type="submit" value="submit"/>
        
        </div>
    </form>
</div>

</body>
</html>