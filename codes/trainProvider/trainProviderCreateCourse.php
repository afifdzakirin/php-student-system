<?php include("../dataconnection.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>TPMS - Create Course</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/trainProvider.css">

    <script>
        function showMessage() {
            alert("Course Created");
        }
    </script>

</head>
<body>

    <?php
    if (isset($_GET['trainerID'])) {
        $trainerID = $_GET['trainerID'];

        // Fetch trainer name from trainingprovider table
        $sql = "SELECT * FROM trainingprovider WHERE trainerID = '$trainerID'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);
        $trainerName = isset($row['trainerName']) ? $row['trainerName'] : '';
    }
    ?>

    <nav>
        <ul>    
        <li><a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Home</a></li>
        <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
        </ul>
    </nav>

    <div class="box-section">
        <div class="profile">
            <img src="../images/profile_picture.png" alt="Profile Picture">
            <h2 style="color: white;"><?php echo $trainerName; ?></h2>
        </div>
        <div class="options">
            <a href="../trainProvider/listCourse.php?trainerPage&trainerID=<?php echo $trainerID; ?>">Dashboard</a>
            <a href="#" style="background-color: #004445; color: white;">Create Course</a>
            <a href="../trainProvider/trainProviderRegisterInstructor.php?trainerID=<?php echo $trainerID; ?>">Register Instructor </a>
            <a href="../trainProvider/trainProviderViewFeedback.php?trainerPage&trainerID=<?php echo $trainerID; ?>">View Feedback</a>
        </div>
    </div>

    <form id="course-form" method="post" action="">
        <label for="course-name">Course Name:</label>
        <input type="text" id="course-name" name="course-name" required><br>

        <label for="course-desc">Course Description:</label>
        <textarea id="course-desc" name="course-desc" required></textarea><br>

        <label for="lesson-1">Lesson 1:</label>
        <textarea id="course-desc" name="lesson-1" required></textarea><br>

        <label for="lesson-2">Lesson 2:</label>
        <textarea id="course-desc" name="lesson-2" required></textarea><br>

        <label for="lesson-3">Lesson 3:</label>
        <textarea id="course-desc" name="lesson-3" required></textarea><br>

        <label for="course-question">Question:</label>
        <textarea id="course-desc" name="course-question" required></textarea><br>

        <label for="course-answer">Answer:</label>
        <textarea id="course-descr" name="course-answer" required></textarea><br>

        <label for="instructor-name">Instructor Name:</label>
        <select id="instructor-name" name="instructor-name" required>
            <option value="">Select Instructor</option>
            <?php
            // Establish database connection
            include("../dataconnection.php");

            // Fetch instructor data with status "available"
            $query = "SELECT instructorID, instructorName FROM instructor WHERE instructorStatus = 'available'";
            $result = mysqli_query($connect, $query);

            // Generate select options
            $options = "";
            while ($row = mysqli_fetch_assoc($result)) {
                $instructorID = $row['instructorID'];
                $instructorName = $row['instructorName'];
                $options .= "<option value='$instructorID'>$instructorName</option>";
            }

            echo $options;
            ?>
        </select><br>

        <label for="course-start">Course Start:</label>
        <input type="date" id="course-start" name="course-start" required><br>

        <label for="course-end">Course End:</label>
        <input type="date" id="course-end" name="course-end" required><br>

        <label for="course-status">Course Status:</label>
        <select id="course-status" name="course-status" required>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select><br>
        <div class="container">
            <input type="submit" name="createbtn" value="CREATE" class="create-button" onclick="showMessage()">
        </div>
    </form>

    <?php
    if (isset($_POST["createbtn"])) {
        $cname = isset($_POST["course-name"]) ? $_POST["course-name"] : "";
        $cdesc = isset($_POST["course-desc"]) ? $_POST["course-desc"] : "";
        $clesson1 = isset($_POST["lesson-1"]) ? $_POST["lesson-1"] : "";
        $clesson2 = isset($_POST["lesson-2"]) ? $_POST["lesson-2"] : "";
        $clesson3 = isset($_POST["lesson-3"]) ? $_POST["lesson-3"] : "";
        $cquestion = isset($_POST["course-question"]) ? $_POST["course-question"] : "";
        $canswer = isset($_POST["course-answer"]) ? $_POST["course-answer"] : "";
        $instructorID = isset($_POST["instructor-name"]) ? $_POST["instructor-name"] : "";
        $cstart = isset($_POST["course-start"]) ? $_POST["course-start"] : "";
        $cend = isset($_POST["course-end"]) ? $_POST["course-end"] : "";
        $cstatus = isset($_POST["course-status"]) ? $_POST["course-status"] : "";

        $sql = "INSERT INTO course (courseName, courseDesc, lesson1, lesson2, lesson3, courseQuestion, courseAnswer,
                    courseInstructorID, courseStart, courseEnd, courseStatus) 
                VALUES ('$cname', '$cdesc', '$clesson1', '$clesson2', '$clesson3', '$cquestion', '$canswer',
                        '$instructorID', '$cstart', '$cend', '$cstatus')";

        $abc = mysqli_query($connect, $sql);

        if (!$abc) {
            die("Cannot create course");
        } else {
            echo "Course created";
        }
    }
    ?>

</body>
</html>
