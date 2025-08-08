<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "user15";
$conn = mysqli_connect($servername, $username, $password, $database);

$showalert = false;
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['user1']);
    $password = $_POST['pass1'];
    $cpassword = $_POST['cpass1'];

    if (empty($username)) {
        $error_message = "Please enter a username.";
    } elseif ($password != $cpassword) {
        $error_message = "Passwords do not match.";
    } else {
        // check if username exists
        $check_query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error_message = "User already exists!";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $insert_query = "INSERT INTO users (username, password, date) VALUES (?, ?, current_timestamp())";
            $stmt = mysqli_prepare($conn, $insert_query);
            mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php");
                exit();
            } else {
                $error_message = "Failed to create account. Please try again later.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body, html { height: 100%; }

.bg-image {
    background: linear-gradient(rgba(0,0,50,0.3), rgba(0,0,50,0.3)), 
                url('dark.jpg') center/cover no-repeat;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

form {
    background: ghostwhite;
    border-radius: 8px;
    text-align: center;
    padding: 40px;
    max-width: 480px;
    width: 100%;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

form header {
    font-size: 28px;
    font-weight: bold;
    color: darkblue;
    margin-bottom: 10px;
}
.form-label {
    margin-top: 10px;
    margin-left: -240px; 
    font-weight: 500;
    font-size: 18px;
}

form .form-control {
    height: 60px;
    margin-bottom: 5px;
    font-size: 17px;
}

.button-container {
    display: flex;
    justify-content: center;
    gap: 10px;
}

#btn1, #btn2 {
    padding: 12px 30px;
    font-weight: bold;
    border-radius: 5px;
    margin-top: 10px;
    transition: all 0.3s ease;
}
#btn1:hover { background-color: #198754; color: white; transform: scale(1.05); }
#btn2:hover { background-color: #343a40; color: white; transform: scale(1.05); }

.alert { margin-top: 10px; }
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("signup-form");
    form.addEventListener("submit", function(event) {
        const password = document.getElementById("password").value;
        const confirm = document.getElementById("confirm-password").value;

        if (password !== confirm) {
            alert("Passwords do not match.");
            event.preventDefault();
        }
    });
});
</script>
</head>
<body>
<div class="bg-image">
    <form id="signup-form" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <header>Sign Up</header>

        <label for="username" class="form-label">Enter your name:</label>
        <input type="text" class="form-control" id="username" name="user1" placeholder="Username" required>

        <label for="password" class="form-label">Create password:</label>
        <input type="password" class="form-control" id="password" name="pass1" placeholder="Password" required>

        <label for="confirm-password" class="form-label">Confirm password:</label>
        <input type="password" class="form-control" id="confirm-password" name="cpass1" placeholder="Confirm password" required>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?= $error_message; ?></div>
        <?php endif; ?>

        <div class="button-container">
            <button type="submit" id="btn1" class="btn btn-outline-success">Submit</button>
            <a href="index.php" class="btn btn-outline-dark" id="btn2">Back</a>
        </div>
    </form>
</div>
</body>
</html>
