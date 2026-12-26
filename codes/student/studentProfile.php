<?php
// Include the data connection file
include("../dataconnection.php");

if (isset($_POST['backBtn'])) {
    $cid = $_GET["studentID"];
    header("Location: ../student/studentMain.php?setPage&studentID=" . $cid);
    exit();
}

// Check if the form is submitted for update
if (isset($_POST['updateBtn'])) {
    // Retrieve form data
    $cid = $_GET["studentID"];
    $cdesc = $_POST["student-username"];
    $cdetail = $_POST["student-password"];
    $cinstructor = $_POST["student-name"];
    $cstart = $_POST["student-email"];
    $cend = $_POST["student-gender"];
    $cstatus = $_POST["student-DoB"];

    // Perform the database update
    $sql = "UPDATE student SET username = '$cdesc',
                             password = '$cdetail',
                             studentName = '$cinstructor',
                             email = '$cstart',
                             gender = '$cend',
                             DoB = '$cstatus'
            WHERE studentID = '$cid'";

    if (mysqli_query($connect, $sql)) {
    } else {
        echo "<script>alert('Error updating database: " . mysqli_error($connect) . "');</script>";
    }
}

?>
<html>

<head>
    <title>Student Course Registration</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update profile?");
        }
    </script>
</head>

<body>

    <?php
    if (isset($_GET["edit"])) {
        $cid = $_GET["studentID"];
        $sql = "SELECT * FROM student WHERE studentID = '$cid'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);

        ?>

        <nav>
            <ul>
                <li><a href="../student/studentMain.php?setPage&studentID=<?php echo $cid; ?>">Home</a></li>
                <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
            </ul>
        </nav>

        <div class="box-section">
            <div class="profile">
                <img src="../images/profile_picture.png" alt="Profile Picture">
                <h2 style="color: white;">
                    <?php echo isset($row['studentName']) ? $row['studentName'] : ''; ?>
                </h2>
                <h3 style="color: white;">
                    <?php echo isset($row['email']) ? $row['email'] : ''; ?>
                </h3>

            </div>
            <div class="options">
                <a href="../student/studentMain.php?setPage&studentID=<?php echo $cid; ?>">Main Menu</a>
                <a href="#" style="background-color: #004445; color: white;">Profile</a>
                <a href="../student/studentCertificates.php?setPage&studentID=<?php echo $cid; ?>">Print Certificate</a>
                <a href="../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>">Learn Other Course</a>
                <a href="../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>">Register New Course</a>
            </div>
        </div>


        <div class="dashboard-container">
            <h1>Student Profile</h1>
        <form id="course-form" method="post" action="">
            <label for="student-username">Username:</label>
            <input type="text" id="student-username" name="student-username"
                value="<?php echo isset($row['username']) ? $row['username'] : ''; ?>"><br>

            <label for="student-password">Password:</label>
            <input type="password" id="student-password" name="student-password"
                value="<?php echo isset($row['password']) ? $row['password'] : ''; ?>"><br>

            <label for="student-name">Student Name:</label>
            <input type="text" id="student-name" name="student-name"
                value="<?php echo isset($row['studentName']) ? $row['studentName'] : ''; ?>"><br>

            <label for="student-email">Student Email:</label>
            <input type="text" id="student-email" name="student-email"
                value="<?php echo isset($row['email']) ? $row['email'] : ''; ?>"><br>

            <label for="student-gender">Student Gender:</label>
            <select id="student-gender" name="student-gender">
                <option value="Male" <?php echo (isset($row['gender']) && $row['gender'] == 'Male') ? 'selected' : ''; ?>>Male
                </option>
                <option value="Female" <?php echo (isset($row['gender']) && $row['gender'] == 'Female') ? 'selected' : ''; ?>>
                    Female</option>
            </select><br>

            <label for="student-DoB">Date of Birth:</label>
            <input type="date" id="student-DoB" name="student-DoB"
                value="<?php echo isset($row['DoB']) ? $row['DoB'] : ''; ?>"><br>

            <div class="container">
                <input type="submit" name="updateBtn" value="Update" class="create-button"
                    onclick="return confirmUpdate();">
                <input type="submit" name="backBtn" value="Back" class="create-button">
            </div>
        </form>
        </div>
        <?php
    }
    ?>
</body>

</html>