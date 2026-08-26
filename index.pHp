```php
<!DOCTYPE html>
<html>

<head>

    <title>College Complaint Management System</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5f9;
        }

        .header {
            background: #1e3a5f;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
        }

        .header p {
            margin-top: 8px;
            font-size: 16px;
        }

        .container {
            width: 80%;
            margin: 60px auto;
            text-align: center;
        }

        .container h2 {
            color: #1e3a5f;
            font-size: 28px;
        }

        .container p {
            color: #555;
            font-size: 17px;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 40px;
        }

        .card {
            background: white;
            width: 300px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #1e3a5f;
            font-size: 22px;
        }

        .card p {
            color: #666;
            min-height: 45px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin-top: 15px;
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
            margin-top: 80px;
            background: #1e3a5f;
            color: white;
            text-align: center;
            padding: 18px;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>College Complaint Management System</h1>

    <p>Submit, Track and Manage College Complaints Easily</p>

</div>


<div class="container">

    <h2>Welcome</h2>

    <p>
        Please select your login option to continue.
    </p>


    <div class="cards">


        <!-- Student -->

        <div class="card">

            <h3>Student</h3>

            <p>
                Submit complaints and track their status.
            </p>

            <a href="student_login.php" class="btn">
                Student Login
            </a>

        </div>


        <!-- Admin / Faculty -->

        <div class="card">

            <h3>Faculty / Admin</h3>

            <p>
                View complaints and manage their status.
            </p>

            <a href="admin_login.php" class="btn">
                Admin Login
            </a>

        </div>


    </div>

</div>


<div class="footer">

    <p>
        © 2026 College Complaint Management System
    </p>

</div>

</body>

</html>
```
