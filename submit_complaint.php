```php
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

if (isset($_POST['submit_complaint'])) {

    $category = trim($_POST['category']);
    $department = trim($_POST['department']);
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);

    // Generate unique complaint ID
    $complaint_id = "CMP" . date("YmdHis") . rand(10, 99);

    $status = "Pending";

    $sql = "INSERT INTO complaints
            (complaint_id, student_id, category, department, subject, description, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sisssss",
        $complaint_id,
        $student_id,
        $category,
        $department,
        $subject,
        $description,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Complaint submitted successfully! Complaint ID: " . $complaint_id;
    } else {
        $message = "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Submit Complaint</title>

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
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .back-btn {
            background: white;
            color: #1e3a5f;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .container {
            width: 600px;
            max-width: 90%;
            margin: 40px auto;
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .form-box h2 {
            margin-top: 0;
            color: #1e3a5f;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 130px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #1e3a5f;
        }

        .submit-btn {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #1e3a5f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #142840;
        }

        .success {
            margin-top: 20px;
            padding: 12px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }

        .error {
            margin-top: 20px;
            padding: 12px;
            background: #ffebee;
            color: #c62828;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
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

    <a href="dashboard.php" class="back-btn">
        Dashboard
    </a>

</div>

<div class="container">

    <div class="form-box">

        <h2>Submit Complaint</h2>

        <form method="POST">

            <label>Category</label>

            <select name="category" required>

                <option value="">Select Category</option>
                <option value="Academic">Academic</option>
                <option value="Infrastructure">Infrastructure</option>
                <option value="Library">Library</option>
                <option value="Hostel">Hostel</option>
                <option value="Transport">Transport</option>
                <option value="Other">Other</option>

            </select>

            <label>Department</label>

            <input
                type="text"
                name="department"
                placeholder="Enter department"
                required
            >

            <label>Subject</label>

            <input
                type="text"
                name="subject"
                placeholder="Enter complaint subject"
                required
            >

            <label>Description</label>

            <textarea
                name="description"
                placeholder="Describe your complaint in detail..."
                required
            ></textarea>

            <button
                type="submit"
                name="submit_complaint"
                class="submit-btn">
                Submit Complaint
            </button>

        </form>

        <?php if ($message != "") { ?>

            <div class="<?php
                echo (strpos($message, 'successfully') !== false)
                ? 'success'
                : 'error';
            ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>

    </div>

</div>

<div class="footer">

    College Complaint Management System © 2026

</div>

</body>

</html>
```
