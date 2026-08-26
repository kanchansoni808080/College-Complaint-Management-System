```php
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>

<!DOCTYPE html>
<html>

<head>

    <title>Student Dashboard</title>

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
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .logout {
            background: #c62828;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .logout:hover {
            background: #a51f1f;
        }

        .container {
            width: 85%;
            margin: 50px auto;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .welcome h2 {
            margin-top: 0;
            color: #1e3a5f;
        }

        .cards {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            width: 300px;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .card h3 {
            color: #1e3a5f;
            font-size: 21px;
        }

        .card p {
            color: #666;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 22px;
            background: #1e3a5f;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn:hover {
            background: #142840;
        }

        .footer {
            margin-top: 70px;
            padding: 18px;
            background: #1e3a5f;
            color: white;
            text-align: center;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>Student Dashboard</h1>

    <a href="student_logout.php" class="logout">
        Logout
    </a>

</div>


<div class="container">

    <div class="welcome">

        <h2>
            Welcome,
            <?php echo htmlspecialchars($student_name); ?>!
        </h2>

        <p>
            Manage your college complaints from the options below.
        </p>

    </div>


    <div class="cards">


        <!-- Submit Complaint -->

        <div class="card">

            <h3>Submit Complaint</h3>

            <p>
                Submit a new complaint to the college administration.
            </p>

            <a href="submit_complaint.php" class="btn">
                Submit Complaint
            </a>

        </div>


        <!-- My Complaints -->

        <div class="card">

            <h3>My Complaints</h3>

            <p>
                View your submitted complaints, status and admin response.
            </p>

            <a href="my_complaints.php" class="btn">
                My Complaints
            </a>

        </div>


    </div>

</div>


<div class="footer">

    College Complaint Management System © 2026

</div>

</body>

</html>
```
