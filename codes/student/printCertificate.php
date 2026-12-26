<?php
require_once '../student/tcpdf/tcpdf.php';

$course_name = $_POST["course_name"];
$studentName = $_POST["studentName"];
$studentEmail = $_POST["studentEmail"];

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');
$pdf->SetTitle('Certificate of Completion');
$pdf->AddPage();
$pdf->SetFont('helvetica', '',12);

$html1 = '
<style>
* {
    text-align: center;
    margin: 0;
    padding: 0;
}

.container {
    width: 100%;
    height: 100%;
    position: relative;
}

.certificate {
    width: 70%;
    margin: 50px auto;
    border: 2px solid #000;
    background-color: #f9f9f9;
}

h1 {
    font-size: 32px;
}

h2 {
    font-size: 24px;
}

.date {
    margin-top: 40px;
}

</style>
<div class="container">
    <div class="certificate">
        <h2>Training Provider Management System</h2>
        <img src="../images/logo.jpg" alt="Logo" width="182" height="130">
        <h2>Certificate of Completion</h2>
        <p>This certifies that</p>
        <h3>' . $studentName . '</h3>
        <h3>(' . $studentEmail . ')</h3>
        <p>has successfully completed the</p>
        <h3>' . $course_name . '</h3>
        <p class="date">on: ' . date('Y-m-d') . '</p>
    </div>
</div>
';

$pdf->writeHTML($html1, true, false, true, false, '');

$pdf->Output($studentName . '-' . $course_name . '-certificate.pdf', 'D');
exit;
?>
