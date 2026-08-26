```php
<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admins
            WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Faculty / Admin Login</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5f9;
        }

        .header {
            background: #1e3a5f;
            color: white;
            text-align: center;
            padding: 22px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .login-container {
            width: 380px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.15);
        }

        .login-container h2 {
            text-align: center;
            color: #1e3a5f;
            margin-bottom: 30px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #1e3a5f;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #1e3a5f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #142840;
        }

        .error {
            margin-top: 18px;
            text-align: center;
            color: #c62828;
            font-weight: bold;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            color: #1e3a5f;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>College Complaint Management System</h1>

</div>


<div class="login-container">

    <h2>Faculty / Admin Login</h2>

    <form method="POST">

        <label>Email</label>

        <input
            type="email"
            name="email"
            placeholder="Enter admin email"
            required
        >

        <br><br>

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button
            type="submit"
            name="login"
            class="login-btn">
            Login
        </button>

    </form>


    <?php if ($message != "") { ?>

        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <div class="back">

        <a href="index.php">
            ← Back to Home
        </a>

    </div>

</div>

</body>

</html>
```
