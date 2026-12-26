<?php
include("../dataconnection.php");
?>

<html>

<head>
    <title>All Student Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">

    <script>
        function confirmUpdate(namee) {
            alert("Certificate of " + namee + " has been downloaded");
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
        $cstudentName = isset($row['studentName']) ? $row['studentName'] : '';
        $cstudentEmail = isset($row['email']) ? $row['email'] : '';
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
                    <?php echo $cstudentName; ?>
                </h2>
                <h3 style="color: white;">
                    <?php echo isset($row['email']) ? $row['email'] : ''; ?>
                </h3>
            </div>
            <div class="options">
                <a href="../student/studentMain.php?setPage&studentID=<?php echo $cid; ?>">Main Menu</a>
                <a href="../student/studentProfile.php?edit&studentID=<?php echo $cid; ?>">Profile</a>
                <a href="#" style="background-color: #004445; color: white;">Print Certificate</a>
                <a href="../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>">Learn Other Course</a>
                <a href="../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>">Register New Course</a>
            </div>
        </div>

        <?php
    }
    ?>

    <div class="dashboard-container">
        <h3>Courses</h3>
        <table class="course-table">
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Print Certificates</th>
                <th>Feedback</th>
            </tr>

            <?php
            $sql = "SELECT c.*, s.status, s.saveCourseID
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
                        <?php echo $row['status']; ?>
                    </td>
                    <td>
                        <?php if ($row['status'] == "Complete") { ?>
                            <form method="post" action="../student/printCertificate.php">
                                <input type="hidden" name="course_name" value="<?php echo $row['courseName']; ?>">
                                <input type="hidden" name="studentName" value="<?php echo $cstudentName; ?>">
                                <input type="hidden" name="studentEmail" value="<?php echo $cstudentEmail; ?>">
                                <button type="submit" name="printCertificate"
                                    onclick="confirmUpdate('<?php echo $row['courseName']; ?>');">
                                    <img src="../images/printer.png" alt="Print" class="edit-icon">
                                </button>
                            </form>
                        <?php } else {
                            echo "Finish the course first";
                        } ?>
                    </td>
                    <td>
                        <?php if ($row['status'] == "Complete") { ?>
                            <button>
                            <a
                                href="../student/studentFeedback.php?setPage&studentID=<?php echo $cid; ?>&feedback&courseID=<?php echo $row['courseID']; ?>">
                                <img src="../images/edit_icon.png" alt="Edit" class="edit-icon">
                            </a>
                            </button>
                        <?php } else {
                            echo "Finish the course first";
                        } ?>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>

</body>

</html>