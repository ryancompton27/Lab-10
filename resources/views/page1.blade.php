<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

    @auth
        
        <h2>Welcome {{$user->name}}!</h2>

        <form action="/logout" method="POST">
            @csrf
            <button>Logout</button>
        </form>

    @else

        <h3>You are not authenticated. Please return to <a href="/">HOME PAGE</a> to login</h3>

    @endauth

</body>
</html>