<?php
include("../dataconnection.php");

if (isset($_GET["setPage"])) {
    $cid = $_GET["studentID"];
    $sql = "SELECT * FROM student WHERE studentID = '$cid'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST["registerCourse"])) {
    $courseID = $_POST["courseID"];
    $studentID = $_POST["studentID"];
    $status = 'InProgress';

    $insertSql = "INSERT INTO saveCourse (studentID, courseID, answer, status) 
                  VALUES ('$studentID', '$courseID', '', '$status')";
    mysqli_query($connect, $insertSql);
}
?>

<html>

<head>
    <title>Student Course Registration</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">

    <script>
        function confirmUpdate(namee) {
            alert(namee + " has been registered");
        }
    </script>
</head>

<body>
    <?php if (isset($_GET["setPage"])) { ?>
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
                <a href="../student/studentProfile.php?edit&studentID=<?php echo $cid; ?>">Profile</a>
                <a href="../student/studentCertificates.php?setPage&studentID=<?php echo $cid; ?>">Print Certificate</a>
                <a href="../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>">Learn Other Course</a>
                <a href="#" style="background-color: #004445; color: white;">Register New Course</a>
            </div>
        </div>
    <?php } ?>

    <div class="dashboard-container">
        <h3>Courses</h3>
        <form method="post" style="margin: 0; padding: 0; width: 100%;">
            <table class="course-table">
                <tr>
                    <th>Title</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Instructor</th>
                    <th>Status</th>
                    <th>Register</th>
                </tr>
                <?php
                $sql = "SELECT c.*, i.instructorName
                FROM course c
                INNER JOIN instructor i ON c.courseInstructorID = i.instructorID
                WHERE c.courseID NOT IN (
                    SELECT courseID
                    FROM savecourse
                    WHERE studentID = $cid
                );
                
                ";
                $result = mysqli_query($connect, $sql);
                $count = mysqli_num_rows($result); //used to count number of rows
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $row['courseName']; ?>
                        </td>
                        <td>
                            <?php echo $row['courseStart']; ?>
                        </td>
                        <td>
                            <?php echo $row['courseEnd']; ?>
                        </td>
                        <td>
                            <?php echo $row['instructorName']; ?>
                        </td>
                        <td>
                            <?php echo $row['courseStatus']; ?>
                        </td>
                        <td>
                            <?php if ($row['courseStatus'] == "open") { ?>
                                <form method="post" action="">
                                    <input type="hidden" name="courseID" value="<?php echo $row['courseID']; ?>">
                                    <input type="hidden" name="studentID" value="<?php echo $cid; ?>">
                                    <button type="submit" class="register-button" name="registerCourse"
                                    onclick="confirmUpdate('<?php echo $row['courseName']; ?>');">
                                        Register
                                    </button>
                                </form>
                            <?php } else {
                                echo "Course Full";
                            } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </form>
    </div>
</body>

</html>