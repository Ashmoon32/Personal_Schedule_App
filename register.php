<?php 
    if(isset($_POST["register_btn"]))
    {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $email = $_POST["email"];

        echo "Username : $username <br>";
        echo "Email : $email <br>"; 
        echo "Password : " . $password;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Personal Schedule App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">
                            Create Account
                        </h3>

                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="form-label">Email addrress</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="register_btn" class="btn btn-primary w-100">Sign up</button>
                        </form>

                        <div class="mt-3 text-center">
                            <small>Already have an account? <a href="login.php">Login</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</body>
</html>