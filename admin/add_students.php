<?php
require_once "../includes/config.php";

// Fetch classes (correct table = classrooms)
$classes = $conn->query("SELECT * FROM classrooms ORDER BY id ASC");

// Fetch sessions
$sessions = $conn->query("SELECT * FROM academic_sessions ORDER BY id DESC");

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $conn->real_escape_string($_POST['name']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $birthdate = $conn->real_escape_string($_POST['birthdate']);
    $address = $conn->real_escape_string($_POST['address']);
    $religion = $conn->real_escape_string($_POST['religion']);
    $class_id = intval($_POST['class_id']);
    $session_id = intval($_POST['session_id']);

    // FIXED: use $sex not $gender
    $insert = $conn->query("
        INSERT INTO students(name, gender, birthdate, address, religion, class_id, session_id)
        VALUES('$name', '$gender', '$birthdate', '$address', '$religion', $class_id, $session_id)
    ");

    if ($insert) {
        $message = "Student added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <style>
        body {
            margin: 0;
            background: #f5f6fa;
            font-family: Arial;
        }

        .layout {
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            background: #111827;
            color: white;
            padding: 15px;
            height: 100vh;
            position: fixed;
        }

        .sidebar h3 { margin-top: 0; }
        .sidebar ul { padding: 0; margin: 0; list-style: none; }
        .sidebar ul li { margin: 10px 0; }

        .sidebar ul li a {
            padding: 10px;
            display: block;
            color: #cdd3df;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li.active a {
            background: #2563eb;
            color: #fff;
        }

        /* MAIN AREA */
        .main {
            margin-left: 200px;
            width: calc(100% - 200px);
        }

        .topbar {
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            width: 550px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        h2 { margin-top: 0; }

        label { font-weight: bold; margin-top: 15px; display: block; }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #bbb;
            margin-top: 5px;
            font-size: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            background: #2563eb;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            background: #d4edda;
            padding: 12px;
            border-left: 4px solid #28a745;
            margin-bottom: 15px;
        }

        .error {
            background: #f8d7da;
            padding: 12px;
            border-left: 4px solid #dc3545;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="layout">

    <div class="sidebar">
        <h3>SCHOOLMO</h3>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li class="active"><a href="add_students.php">Add Student</a></li>
            <li><a href="students.php">Students List</a></li>
            <li><a href="classrooms.php">Classrooms</a></li>
            <li><a href="teachers.php">Teachers</a></li>
            <li><a href="subjects.php">Subjects</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main">

        <div class="topbar">
            <h3>COLAB ACADEMY</h3>
            <div>
                <strong>Admin</strong><br>
                <span>Administrator</span>
            </div>
        </div>

        <div class="container">
            <div class="card">

                <h2>Add New Student</h2>

                <?php if ($message): ?>
                    <div class="<?= strpos($message, 'success') !== false ? 'success' : 'error' ?>">
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <label>Student Name:</label>
                    <input type="text" name="name" required>

                    <label>Sex:</label>
                    <select name="gender" required>
                        <option value="">-- Select Sex --</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>

                    <label>Birthdate:</label>
                    <input type="date" name="birthdate" required>

                    <label>Address:</label>
                    <input type="text" name="address" required>

                    <label>Religion:</label>
                    <input type="text" name="religion" required>

                    <label>Select Class:</label>
                    <select name="class_id" required>
                        <option value="">-- Choose Class --</option>
                        <?php while($c = $classes->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label>Select Academic Session:</label>
                    <select name="session_id" required>
                        <option value="">-- Choose Session --</option>
                        <?php while($s = $sessions->fetch_assoc()): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= $s['session_name'] ?> - <?= $s['term'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <button type="submit">Add Student</button>

                </form>

            </div>
        </div>

    </div>

</div>

</body>
</html>
