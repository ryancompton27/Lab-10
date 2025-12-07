<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div style="border:2px solid #444; padding:10px">
        <h2>Login</h2>
        <form action="/login" method="POST" >
            @csrf
            <input type="text" name="loginName" id="name" placeholder="name"> <br>
            <input type="password" name="loginPassword" id="password" placeholder="password"> <br>
            <button>Login</button>
        </form>
        
        <h3>Not a member yet? Please <a href="/register">Sign Up</a> here</h3>
    </div>
    
</body>
</html>