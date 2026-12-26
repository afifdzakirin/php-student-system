<?php
include("../dataconnection.php");

if (isset($_POST['updateBtn'])) {
    $sid = $_POST["studentID"];
    $cid = $_POST["courseID"];
    $status = $_POST["status"];

    $updatesql = "UPDATE savecourse SET status = '$status' WHERE courseID = '$cid' AND studentID = '$sid' ";

    if (mysqli_query($connect, $updatesql)) {
        echo "<script>alert('Update successful!');</script>";
    } else {
        echo "<script>alert('Error updating database: " . mysqli_error($connect) . "');</script>";
    }
}

?>

<html>

<head>
    <title>Detail Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/instructor.css">
    <script>
        function confirmUpdate() {
            return confirm("Update student progress?");
        }
    </script>
</head>

<body>

    <?php
    if (isset($_GET["setPage"])) {
        $iid = $_GET["instructorID"];
        $cid = $_GET["courseID"];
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
                <h2 style="color: white;">
                    <?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?>
                </h2>
            </div>
            <div class="options">
                <a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Main Menu</a>
                <a href="../instructor/instructorViewCourse.php?viewCourse&instructorID=<?php echo $iid; ?>">View Course</a>
                <a href="#" style="background-color: #004445; color: white;">Course Details</a>
                <a href="../instructor/instructorProfile.php?edit&instructorID=<?php echo $iid; ?>">Profile</a>
            </div>
        </div>
        <?php
    }
    ?>
    <br>

    <div class="dashboard-container">
        <?php
        if (isset($_GET["detail"])) {
            $iid = $_GET["instructorID"];
            $cid = $_GET["courseID"];
            $sql = "SELECT * FROM course WHERE course.courseID = '$cid'";
            $result = mysqli_query($connect, $sql);
            $row = mysqli_fetch_assoc($result);
            ?>
            <h1>
                <?php echo isset($row['courseName']) ? $row['courseName'] : ''; ?>
            </h1>

            <h3>Description :</h3>
            <p>
                <?php echo isset($row['courseDesc']) ? $row['courseDesc'] : ''; ?>
            </p>

            <h2>Lessons </h2>
            <h3>Lesson 1 :</h3>
            <p>
                <?php echo isset($row['lesson1']) ? $row['lesson1'] : ''; ?>
            </p>

            <h3>Lesson 2 :</h3>
            <p>
                <?php echo isset($row['lesson2']) ? $row['lesson2'] : ''; ?>
            </p>

            <h3>Lesson 3 :</h3>
            <p>
                <?php echo isset($row['lesson3']) ? $row['lesson3'] : ''; ?>
            </p>

            <h3>Questions :</h3>
            <p>
                <?php echo isset($row['courseQuestion']) ? $row['courseQuestion'] : ''; ?>
            </p>
            <h3>Answer :</h3>
            <p>
                <?php echo isset($row['courseAnswer']) ? $row['courseAnswer'] : ''; ?>
            </p>

            <table class="course-table">
                <tr>
                    <th>Student Name</th>
                    <th>Answer</th>
                    <th style="width: 25%">Status</th>
                    <th style="width: 20%">Save</th>
                </tr>

                <?php
                $sql2 = "SELECT savecourse.saveCourseID, student.studentName, savecourse.answer, savecourse.status, student.studentID
                         FROM student JOIN savecourse ON student.studentID = savecourse.studentID
                         WHERE savecourse.courseID = '$cid'";
                $result2 = mysqli_query($connect, $sql2);
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    $saveCourseID = $row2['saveCourseID'];
                    ?>
                    <tr>
                        <td>
                            <?php echo $row2['studentName']; ?>
                        </td>
                        <td>
                            <?php echo $row2['answer']; ?>
                        </td>
                        <td>
                            <select id="statusSelect-<?php echo $saveCourseID; ?>" style="width: auto; align: center;" name="status">
                                <option value="Complete" <?php echo (isset($row2['status']) && $row2['status'] == 'Complete') ? 'selected' : ''; ?>>Complete</option>
                                <option value="InProgress" <?php echo (isset($row2['status']) && $row2['status'] == 'InProgress') ? 'selected' : ''; ?>>In Progress</option>
                            </select>
                        </td>
                        <td style="text-align: center;">
                            <form method="post">
                                <input type="hidden" name="courseID" value="<?php echo $cid; ?>">
                                <input type="hidden" name="studentID" value="<?php echo $row2['studentID']; ?>">
                                <input type="hidden" name="status" id="statusInput-<?php echo $saveCourseID; ?>" value="<?php echo $row2['status']; ?>">
                                <button type="submit" name="updateBtn" onclick="return confirmUpdate();">
                                    <img src="../images/save.png" alt="update" class="update-icon">
                                </button>
                            </form>
                        </td>
                        <script>
                            document.getElementById('statusSelect-<?php echo $saveCourseID; ?>').addEventListener('change', function () {
                                var selectedOption = this.options[this.selectedIndex].value;
                                document.getElementById('statusInput-<?php echo $saveCourseID; ?>').value = selectedOption;
                            });
                        </script>
                    </tr>
                    <?php
                }
                ?>
            </table>

            <div class="container">
                <form method="get" action="../instructor/instructorViewCourse.php">
                    <input type="hidden" name="viewCourse">
                    <input type="hidden" name="instructorID" value="<?php echo $iid; ?>">
                    <input type="submit" name="backBtn" value="Back" class="create-button-course">
                </form>
            </div>

            <?php
        }
        ?>

    </div>

</body>

</html>
