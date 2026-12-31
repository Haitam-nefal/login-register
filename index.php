<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-register</title>
</head>

<body>
    <fieldset>
        <legend>Register</legend>
        <form action="/../utils/Auth/register.php" method="POST">
            <div>
                <label for="firstName">firstName</label>
                <input type="text" name="firstName" id="firstName">
            </div>
            <div>
                <label for="lastName">lastName</label>
                <input type="text" name="lastName" id="lastName">
            </div>
            <div>
                <label for="email">email</label>
                <input type="email" name="email" id="email">
            </div>
            <div>
                <label for="password">password</label>
                <input type="password" name="password" id="password">
            </div>
            <div>
                <label for="password_confirmation">password confirmation</label>
                <input type="password" name="password_confirmation" id="password_confirmation">
            </div>
            <button type="submit">register</button>
        </form>
    </fieldset>

    <fieldset>
        <legend>Login</legend>
        <form action="/../utils/Auth/login.php" method="POST" enctype="multipart/form-data">
            <div>
                <label for="email">email</label>
                <input type="email" name="email" id="email">
            </div>
            <div>
                <label for="password">password</label>
                <input type="password" name="password" id="password">
            </div>
            <button type="submit">register</button>
        </form>
    </fieldset>

</body>

</html>