<?php
// a database connection
include("../dataconnection.php");
?>

<html>

<head>
    <title>Student Main Menu</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/student.css">
    <style>
        .button {
            background-color: #F8B400;
            border: none;
            color: white;
            width: 215px;
            padding: 16px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            transition-duration: 0.4s;
            cursor: pointer;
        }

        .buttonMenu {
            background-color: white; 
            color: black; 
            border: 2px solid #F8B400;
            border-radius: 8px;
        }

        .buttonMenu:hover {
            background-color: #F8B400;
            box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);
            color: white;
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
        <br><br><br>

        <nav>
            <ul>
                <li><a href="../student/studentMain.php?setPage&studentID=<?php echo $cid; ?>">Home</a></li>
                <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
            </ul>
        </nav>
        <div class="student-section">
            <h1>Training Provider Management System</h1>
            <h2>(Student)</h2>
            <div class="student-details">
                <img src="../images/profile_picture.png" alt="Profile Picture">
            </div>

            <p>Name:
                <?php echo isset($row['studentName']) ? $row['studentName'] : ''; ?>
            </p>
            <p>email:
                <?php echo isset($row['email']) ? $row['email'] : ''; ?>
            </p>

            <div class="menu-container">
                <table class="menu-table">
                    <tr>
                        <th colspan="2">
                            <h3>Main Menu</h3>
                        </th>
                    </tr>
                    <tr>
                        <td>
                            <button class="button buttonMenu" onclick="viewProfile()">View Profile</button>
                        </td>
                        <td>
                            <button class="button buttonMenu" onclick="printCertificate()">Print Certificates</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <button class="button buttonMenu" onclick="learnRegisteredCourse()">Learn Registered Course</button>
                        </td>
                        <td>
                            <button class="button buttonMenu" onclick="viewAllCourse()">Register New Course</button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <script>
            function viewProfile() {
                // Add your logic to handle the view profile button click event
                console.log('View Profile button clicked');
                // You can also redirect to the desired page using JavaScript, for example:
                window.location.href = '../student/studentProfile.php?edit&studentID=<?php echo $cid; ?>';
            }

            function printCertificate() {
                // Add your logic to handle the view profile button click event
                console.log('View Profile button clicked');
                // You can also redirect to the desired page using JavaScript, for example:
                window.location.href = '../student/studentCertificates.php?setPage&studentID=<?php echo $cid; ?>';
            }

            function learnRegisteredCourse() {
                // Add your logic to handle the learn registered course button click event
                console.log('Learn Registered Course button clicked');
                // You can also redirect to the desired page using JavaScript, for example:
                window.location.href = '../student/studentAllCourse.php?setPage&studentID=<?php echo $cid; ?>';
            }

            function viewAllCourse() {
                // Add your logic to handle the view all course button click event
                console.log('View All Course button clicked');
                // You can also redirect to the desired page using JavaScript, for example:
                window.location.href = '../student/studentRegister.php?setPage&studentID=<?php echo $cid; ?>';
            }
        </script>
        <?php
    }
    ?>
</body>

</html>