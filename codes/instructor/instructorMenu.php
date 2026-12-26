<?php
// a database connection
include("../dataconnection.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructor Menu</title>
    <link rel="stylesheet" type="text/css" href="../css/styles/instructor.css">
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
        $iid = $_GET["instructorID"];
        $sql = "SELECT * FROM instructor WHERE instructorID = '$iid'";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>
        <br><br><br>

        <nav>
            <ul>
                <li><a href="../instructor/instructorMenu.php?setPage&instructorID=<?php echo $iid; ?>">Home</a></li>
                <li><a href="../main/home.php" class="rightmost">Log Out</a></li>
            </ul>
        </nav>

        <div class="instructor-section">
            <h1>Training Provider Management System</h1>
            <h2>(Instructor)</h2>
            <div class="instructor-details">
                <p>Name: <?php echo isset($row['instructorName']) ? $row['instructorName'] : ''; ?></p>
                <p>Email: <?php echo isset($row['email']) ? $row['email'] : ''; ?></p>
            </div>
            
            <div class="menu-container">
                <h3>Menu</h3>
                <table class="menu-table">
                    <tr>
                        <td>
                            <button class="button buttonMenu" onclick="viewCourses()">View Course Details</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <button class="button buttonMenu" onclick="viewProfile()">View Profile</button>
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
                window.location.href = '../instructor/instructorProfile.php?edit&instructorID=<?php echo $iid; ?>';
            }

            function viewCourses() {
                // Add your logic to handle the view all course button click event
                console.log('View All Course button clicked');
                // You can also redirect to the desired page using JavaScript, for example:
                window.location.href = '../instructor/instructorViewCourse.php?instructorID=<?php echo $iid; ?>';
            }
        </script>
        <?php
    }
    ?>

</body>
</html>