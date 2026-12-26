<?php
include("../dataconnection.php");

if (isset($_POST["quitButton"])) {
    $courseID = $_POST["courseID"];
    $studentID = $_POST["studentID"];

    $sql = "DELETE FROM savecourse WHERE studentID = $studentID and courseID = $courseID";
    mysqli_query($connect, $sql);
}
?>

<html>

<head>
    <title>All Student Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">
    <script>
        function confirmUpdate(namee) {
            return confirm("Are you sure you want to quit " + namee + "?");
        }
    </script>

</head>

<body>
    <?php
    if (isset($_GET["setPage"])) {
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
                <a href="../student/studentProfile.php?edit&studentID=<?php echo $cid; ?>">Profile</a>
                <a href="../student/studentCertificates.php?setPage&studentID=<?php echo $cid; ?>">Print Certificate</a>
                <a href="#" style="background-color: #004445; color: white;">Learn Other Course</a>
                <a href="../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>">Register New Course</a>
            </div>
        </div>
    <?php } ?>

    <div class="dashboard-container">
        <h3>Courses</h3>
        <table class="course-table">
            <tr>
                <th>Title</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Learn Now</th>
                <th>Quit the class</th>
            </tr>
            <?php
            $sql = "SELECT c.*, s.status , s.saveCourseID
            FROM course c
            INNER JOIN savecourse s ON c.courseID = s.courseID
            WHERE s.studentID = $cid";
            $result = mysqli_query($connect, $sql);
            $count = mysqli_num_rows($result);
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
                        <?php echo $row['status']; ?>
                    </td>
                    <td>
                        <a
                            href="../student/studentLearn.php?setPage&studentID=<?php echo $cid; ?>&learn&courseID=<?php echo $row['courseID']; ?>&saveCourseID=<?php echo $row['saveCourseID']; ?>">
                            <img src="../images/edit_icon.png" alt="Edit" class="edit-icon">
                        </a>
                    </td>
                    <td>
                        <form method="post" action="">
                            <input type="hidden" name="courseID" value="<?php echo $row['courseID']; ?>">
                            <input type="hidden" name="studentID" value="<?php echo $cid; ?>">
                            <button type="submit" name="quitButton"
                                onclick="return confirmUpdate('<?php echo $row['courseName']; ?>');">
                                <img src="../images/delete_icon.png" alt="Quit" class="edit-icon">
                            </button>
                        </form>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
</body>

</html>