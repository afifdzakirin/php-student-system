<?php
// Include the data connection file
include("../dataconnection.php");

if (isset($_GET["viewCouse"])) {
    $iid = $_GET["instructorID"];
    $sql = "SELECT * FROM instructor WHERE instructorID = '$iid'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructor View Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/instructor.css">
</head>

<body>
    <?php
    if (isset($_GET["instructorID"])) {
        $iid = $_GET["instructorID"];
        $sql = "SELECT * FROM instructor WHERE instructorID = '$iid'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>

    <nav>
        <ul>
            <li><a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Home</a></li>
            <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
        </ul>
    </nav>

    <div class="box-section">
        <div class="profile">
            <img src="../images/profile_picture.png" alt="Profile Picture">
            <h2 style="color: white;"><?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?></h2>

        </div>
        <div class="options">
            <a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Main Menu</a>
            <a href="#" style="background-color: #004445; color: white;">View Course</a>
            <a href="../instructor/instructorProfile.php?edit&instructorID=<?php echo $iid; ?>">Profile</a>
        </div>
    </div>

    <br>

    <div class="dashboard-container">
        <h3>Courses</h3>
        <table class="course-table">
            <tr>
                <th>Title</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Details</th>
            </tr>

            <?php
            $sql = "SELECT course.*, instructor.instructorName FROM course 
                    JOIN instructor 
                    ON course.courseInstructorID = instructor.instructorID WHERE courseInstructorID = '$iid'";
            $result = mysqli_query($connect, $sql);
            $count = mysqli_num_rows($result);

            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['courseName']; ?></td>
                    <td style="text-align: center;"><?php echo $row['courseStart']; ?></td>
                    <td style="text-align: center;"><?php echo $row['courseEnd']; ?></td>
                    <td style="text-align: center;">
                        <a href="../instructor/instructorCourseDetail.php?setPage&instructorID=<?php echo $iid; ?>&detail&courseID=<?php echo $row['courseID']; ?>">
                        <img src="../images/lesson_details.png" alt="lesson" class="lesson-icon"></a>
                    </td>
                </tr>
            <?php
            }
            ?>

                    
        </table>
    </div>
        <?php
    }
    ?>

</body>

</html>
