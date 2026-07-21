<?php

header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("CSRF token validation failed");
}
// Include DB connection

include 'admin/dbconn.php';



// Load PHPMailer

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\Exception;



require 'PHPMailer/src/Exception.php';

require 'PHPMailer/src/PHPMailer.php';

require 'PHPMailer/src/SMTP.php';



// Create upload directory if required

$uploadDir = "upload/my-career-my-identity";

if (!file_exists($uploadDir)) {

    mkdir($uploadDir, 0777, true);

}



// Check if table exists

$tableName = "my_career_my_identity";

$tableCheckQuery = "SHOW TABLES LIKE '$tableName'";

$result = $conn->query($tableCheckQuery);



if ($result->num_rows == 0) {

    $createTableQuery = "CREATE TABLE $tableName (

        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,

        first_name VARCHAR(30),

        last_name VARCHAR(30),

        email VARCHAR(200),

        message TEXT,

        file_name VARCHAR(255),

        submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    )";



    if ($conn->query($createTableQuery) === FALSE) {

        die("Error creating table: " . $conn->error);

    }

}



// Process form

if ($_SERVER["REQUEST_METHOD"] == "POST") {



    // *** No mandatory fields ***

   $firstName = trim($_POST['fname'] ?? '');
$lastName  = trim($_POST['lname'] ?? '');
$email     = trim($_POST['email'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$messageText = trim($_POST['text'] ?? '');

$q1 = trim($_POST['q1'] ?? '');
$q2 = trim($_POST['q2'] ?? '');
$q3 = trim($_POST['q3'] ?? '');
$q4 = trim($_POST['q4'] ?? '');
$q5 = trim($_POST['q5'] ?? '');
$q6 = trim($_POST['q6'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    alertRedirect("Invalid email address.");
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    alertRedirect("Invalid phone number.");
}

if (
    empty($firstName) ||
    empty($lastName) ||
    empty($email) ||
    empty($phone)
) {
    alertRedirect("Please fill all required fields.");
}

$firstNameSafe = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
$lastNameSafe  = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');
$emailSafe     = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$phoneSafe     = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

$q1Safe = htmlspecialchars($q1, ENT_QUOTES, 'UTF-8');
$q2Safe = htmlspecialchars($q2, ENT_QUOTES, 'UTF-8');
$q3Safe = htmlspecialchars($q3, ENT_QUOTES, 'UTF-8');
$q4Safe = htmlspecialchars($q4, ENT_QUOTES, 'UTF-8');
$q5Safe = htmlspecialchars($q5, ENT_QUOTES, 'UTF-8');
$q6Safe = htmlspecialchars($q6, ENT_QUOTES, 'UTF-8');



    // ----------------------------

    // FILE UPLOAD (OPTIONAL)

    // ----------------------------

    $targetDir = "$uploadDir/";

    $randomFileName = "No file uploaded";

    $filePath = "";



    if (!empty($_FILES["file"]["name"])) {



        $randomFileName = uniqid() . '_' . basename($_FILES["file"]["name"]);

        $targetFile = $targetDir . $randomFileName;



       $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

$imageInfo = getimagesize($_FILES["file"]["tmp_name"]);

if ($imageInfo === false) {
    alertRedirect("Only valid image files are allowed.");
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES["file"]["tmp_name"]);
finfo_close($finfo);

$allowedMime = [
    "image/jpeg",
    "image/png",
    "image/gif"
];

if (!in_array($mime, $allowedMime)) {
    alertRedirect("Invalid file type.");
}

$allowed = ["jpg", "jpeg", "png", "gif"];



        // Validate file only if uploaded

        if (!in_array($fileType, $allowed)) {

            alertAndReturn("Only JPG, JPEG, PNG, GIF allowed");

        }



        if ($_FILES["file"]["size"] > 5000000) {

            alertAndReturn("File too large. Max 5MB allowed.");

        }



        if (!getimagesize($_FILES["file"]["tmp_name"])) {

            alertAndReturn("Uploaded file is not a valid image.");

        }



        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {

          alertRedirect("Error uploading file.", "error");
        }



        $filePath = $targetFile;

    }



    // Insert into database

   $sql = "INSERT INTO $tableName
(first_name,last_name,email,phone,message,file_name,q1,q2,q3,q4,q5,q6)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    alertRedirect("Database Error", "error");
}

$stmt->bind_param(
    "ssssssssssss",
    $firstName,
    $lastName,
    $email,
    $phone,
    $messageText,
    $randomFileName,
    $q1,
    $q2,
    $q3,
    $q4,
    $q5,
    $q6
);

$stmt->execute();
$stmt->close();
    }



    // -----------------------

    //  EMAIL USING PHPMailer

    // -----------------------



    $mail = new PHPMailer(true);



    try {

        // SMTP config

        $mail->isSMTP();

        $mail->Host       = 'odishacareerguidance.com';

        $mail->SMTPAuth   = true;

        $mail->Username   = 'mocareerinfo@odishacareerguidance.com';

        $mail->Password   = 'yK(X2k8xs(SU';

        $mail->SMTPSecure = 'ssl';

        $mail->Port       = 465;



        // UTF-8 support for emojis ✔

        $mail->CharSet  = 'UTF-8';

        $mail->Encoding = 'base64';



        // Sender / Receiver

        $mail->setFrom('mocareerinfo@odishacareerguidance.com', 'Odisha Career Guidance');

        $mail->addAddress('odishacareerguidance@gmail.com');



        // Attach file only if uploaded

        if ($filePath !== "") {

            $mail->addAttachment($filePath, $randomFileName);

        }



        // Subject (Emoji OK)

        $mail->Subject = "🧭 New Submission | My Career My Identity [OD]| $firstName";



        // Email Body (HTML)

        $mail->isHTML(true);

        $mail->Body = "

        <table width='100%' style='background:#f1f1f1;padding:30px;font-family:Arial,sans-serif;'>

            <tr><td align='center'>

                <table width='600' style='background:white;padding:25px;border-radius:10px;'>



                    <tr><td align='center'>

                        <h2 style='margin:0;color:#333;'>🧭 New Submission</h2>

                        <p style='margin:0;color:#666;'>My Career My Identity</p>

                    </td></tr>



                    <tr><td style='padding:15px;'>

                        <p><strong>Name:</strong> $firstNameSafe $lastNameSafe</p>

                        <p><strong>Email:</strong>$emailSafe</p>
                        <p><strong>Phone:</strong> $phoneSafe</p>
                         


    <p><strong>Career Action Plan:</strong></p>

    <p><strong>Q1:</strong><br>$q1Safe</p>
    <p><strong>Q2:</strong><br>$q2Safe</p>
    <p><strong>Q3:</strong><br>$q3Safe</p>
    <p><strong>Q4:</strong><br>$q4Safe</p>
    <p><strong>Q5:</strong><br>$q5Safe</p>
    <p><strong>Q6:</strong><br>$q6Safe</p>


                        <p><strong>Attachment:</strong> $randomFileName</p>

                    </td></tr>



                </table>

            </td></tr>

        </table>

        ";



        $mail->send();

alertRedirect("ଧନ୍ୟବାଦ! ଆପଣଙ୍କର ଜମାଦେୟ ସଫଳତାର ସହିତ ଦାଖଲ ହୋଇସାରିଛି ।", "success");




    } catch (Exception $e) {

    error_log($mail->ErrorInfo);

    alertRedirect("ଆପଣଙ୍କର ଫର୍ମ ସେଭ୍ ହୋଇଛି, କିନ୍ତୁ ଇମେଲ୍ ପଠାଇବାରେ ସମସ୍ୟା ହୋଇଛି।");

}





// Function for alerts + redirect

function alertRedirect($msg, $type = "success") {
    $msg = urlencode($msg);
    header("Location: my-career-my-identity.php?status=$type&msg=$msg");
    exit();
}



?>

