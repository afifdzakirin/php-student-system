<?php
include("../dataconnection.php");

if (isset($_POST['backBtn'])) {
    header("Location: ../student/studentAllCourse.php?setPage&studentID=". $_GET["studentID"]);
    exit();
}

if (isset($_POST['saveBtn'])) {
    $csaveCourseID = $_GET["saveCourseID"];
    $cdesc = $_POST["answer--"];

    $sql = "UPDATE savecourse SET answer = '$cdesc' WHERE saveCourseID = '$csaveCourseID'";

    if (mysqli_query($connect, $sql)) {

    } else {
        echo "<script>alert('Error updating database: " . mysqli_error($connect) . "');</script>";
    }
}
?>


<html>

<head>
    <title>Learn Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">
    <style>
        #clock {
            position: absolute;
            right: 10px;
            text-align: right;
            font-family: verdana;
            background-color: orange;
            border: 3px solid black;
            padding: 3px;
            width: 14%;
        }
    </style>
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
                <a href="../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>">Learn Other Course</a>
                <a href="#" style="background-color: #004445; color: white;">Now Learn</a>
                <a href="../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>">Register New Course</a>
            </div>
        </div>


        <?php
    }
    ?>
    <br><br><br>

    <div id="clock"></div>

    <div class="dashboard-container">
        <?php
        if (isset($_GET["learn"])) {
            $cid = $_GET["courseID"];
            $saveCourseID = $_GET["saveCourseID"]; // Add saveCourseID parameter
        
            $sql = "SELECT c.*, s.answer, i.instructorName
            FROM course c
            JOIN savecourse s ON c.courseID = s.courseID
            JOIN instructor i ON c.courseInstructorID = i.instructorID
            WHERE c.courseID = '$cid' AND s.saveCourseID = '$saveCourseID'";
            $result = mysqli_query($connect, $sql);
            $row = mysqli_fetch_assoc($result);
            ?>
            <h1>
                <?php echo isset($row['courseName']) ? $row['courseName'] : ''; ?>
            </h1>

            <p>Instructor :
                <?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?>
            </p>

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

            <h3>Questions</h3>
            
            <div class="question">
                <p><?php echo isset($row['courseQuestion']) ? $row['courseQuestion'] : ''; ?></p>
                <form method="post" style="margin : auto; width: fit-content;">
                    <textarea id="answer--"
                        name="answer--"><?php echo isset($row['answer']) ? $row['answer'] : ''; ?></textarea>
                    <br><br>
                    <input type="submit" name="saveBtn" value="Save" class="create-button">
                    <input type="submit" name="backBtn" value="Back" class="create-button">
                </form>
            </div>
            <?php
        } // Add this closing bracket to close the if condition properly
        ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script>
        // Real-time clock using Moment.js library
        setInterval(function () {
            var now = moment().format('HH:mm:ss');
            now = "Time: " + now;
            document.getElementById('clock').innerText = now;
        }, 1000);
    </script>

</body>

</html>