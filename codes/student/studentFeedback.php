<?php
include("../dataconnection.php");

if (isset($_POST['backBtn'])) {
    $cid = $_GET["studentID"];
    header("Location: ../student/studentCertificates.php?setPage&studentID=" . $cid);
    exit();
}

if (isset($_POST["feedbackBtn"])) {
    $courseID = $_GET["courseID"];
    $studentID = $_GET["studentID"];
    $cfeedbackCourse = $_POST["feedbackCourse"];
    $cfeedbackInstructor = $_POST["feedbackInstructor"];
    $cfeedbackOther = $_POST["feedbackOther"];
    $cfeedbackDate = date('Y-m-d');


    $insertSql = "INSERT INTO feedback (studentID, courseID, feedbackCourse, feedbackInstructor, feedbackOther, feedbackDate) 
                  VALUES ('$studentID', '$courseID', '$cfeedbackCourse', '$cfeedbackInstructor', '$cfeedbackOther', '$cfeedbackDate')";
    mysqli_query($connect, $insertSql);
}
?>

<html>

<head>
    <title>All Student Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">

    <script>
        function confirmUpdate() {
            alert("Student Feedbacak has been submited");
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
                <a href="../student/studentCertificates.php?setPage&studentID=<?php echo $cid; ?>">Print Certificate</a>
                <a href="#" style="background-color: #004445; color: white;">FeedBack</a>
                <a href="../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>">Learn Other Course</a>
                <a href="../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>">Register New Course</a>
            </div>
        </div>

        <?php
    }
    ?>


    <div class="dashboard-container">

        <h1>Student Feedback Form</h1>
        <?php
        if (isset($_GET["feedback"])) {
            $ccourseID = $_GET["courseID"];
            $cid = $_GET["studentID"];

            $sql = "SELECT c.*, i.instructorName
            FROM course c
            JOIN instructor i ON c.courseInstructorID = i.instructorID
            WHERE c.courseID = '$ccourseID';";

            $result = mysqli_query($connect, $sql);
            $row = mysqli_fetch_assoc($result);
            ?>

            <p>Course :
                <?php echo isset($row['courseName']) ? $row['courseName'] : ''; ?>
            </p>
            <p>Instructor :
                <?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?>
            </p>
            <p>Date :
                <?php echo date('Y-m-d'); ?>
            </p>

            <form id="course-form" method="post" action="">

                <label for="feedbackCourse">Course Feedback :</label>
                <textarea id="feedbackCourse" name="feedbackCourse" ></textarea><br>

                <label for="feedbackInstructor">Instructor Feedback:</label>
                <textarea id="feedbackInstructor" name="feedbackInstructor" ></textarea><br>

                <label for="feedbackOther">Other Feedback:</label>
                <textarea id="feedbackOther" name="feedbackOther" ></textarea><br>

                <br><br>

                <div class="container">
                    <input type="submit" name="feedbackBtn" value="Submit" class="create-button"
                        onclick="return confirmUpdate();">
                    <input type="submit" name="backBtn" value="Back" class="create-button">
                </div>
            </form>

            <?php
        }
        ?>
    </div>

</body>

</html>