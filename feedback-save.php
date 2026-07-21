<?php
// ---------------- SECURITY HEADERS ----------------
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// ---------------- SECURE SESSION COOKIE ----------------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\Exception;



require 'PHPMailer/src/Exception.php';

require 'PHPMailer/src/PHPMailer.php';

require 'PHPMailer/src/SMTP.php';



include 'admin/dbconn.php';



// ----------------------

// FILE UPLOAD

// ----------------------

$uploadDir = "upload/feedback";

if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);



$tableName = "feedback";

$check = $conn->query("SHOW TABLES LIKE '$tableName'");

if ($check->num_rows == 0) {

    $conn->query("

        CREATE TABLE $tableName (

            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,

            first_name VARCHAR(50),

            last_name VARCHAR(50),

            email VARCHAR(100),

            Phonenumber VARCHAR(20),

            message TEXT,

            file_name VARCHAR(255),

            submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )

    ");

}


/* ---------------- CSRF VALIDATION ---------------- */

if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("CSRF token validation failed.");
}

unset($_SESSION['csrf_token']);


if ($_SERVER["REQUEST_METHOD"] == "POST") {



/* ---------------- FORM DATA ---------------- */

$firstName  = trim($_POST['fname'] ?? '');
$lastName   = trim($_POST['lname'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['Phonenumber'] ?? '');
$messageText = trim($_POST['text'] ?? '');

// First Name
if (!empty($firstName) && !preg_match('/^[A-Za-z ]{2,50}$/', $firstName)) {
    die("Invalid first name.");
}

// Last Name
if (!empty($lastName) && !preg_match('/^[A-Za-z ]{2,50}$/', $lastName)) {
    die("Invalid last name.");
}

// Email
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email.");
}

// Phone
if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
    die("Invalid phone number.");
}

// Feedback Required
if (empty($messageText)) {
    die("Feedback message is required.");
}


/* ---------------- XSS PROTECTION ---------------- */


$firstNameSafe = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');

$lastNameSafe = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');

$emailSafe = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

$phoneSafe = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');

$messageSafe = nl2br(
    htmlspecialchars($messageText, ENT_QUOTES, 'UTF-8')
);

    // -----------------------------------

    // FILE UPLOAD (optional)

    // -----------------------------------

    /* ---------------- FILE VALIDATION ---------------- */

$allowedExtensions = ['jpg', 'jpeg', 'png', 'mp4', 'mov'];

$fileExtension = strtolower(
    pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION)
);

if (!in_array($fileExtension, $allowedExtensions)) {

    die("Invalid file type!");

}
    $randomFileName = "";

if (!empty($_FILES["file"]["name"])) {

    $allowedExtensions = ['jpg','jpeg','png','mp4','mov'];

    $allowedMime = [
        'image/jpeg',
        'image/png',
        'video/mp4',
        'video/quicktime'
    ];

    $fileExtension = strtolower(
        pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION)
    );

    if (!in_array($fileExtension, $allowedExtensions)) {
        die("Invalid file extension.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES["file"]["tmp_name"]);
    finfo_close($finfo);

    if (!in_array($mime, $allowedMime)) {
        die("Invalid file type.");
    }

    if ($_FILES["file"]["size"] > 10 * 1024 * 1024) {
        die("Maximum upload size is 10MB.");
    }

    $randomFileName = bin2hex(random_bytes(16)) . "_" . basename($_FILES["file"]["name"]);

    $targetFile = "$uploadDir/$randomFileName";

    if (!move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        die("File upload failed.");
    }
}



   /* ---------------- SAVE INTO DATABASE ---------------- */

$sql = "INSERT INTO feedback 
(first_name, last_name, email, Phonenumber, message, file_name) 
VALUES (?, ?, ?, ?, ?, ?)";


if ($stmt = $conn->prepare($sql)) {

    // Bind parameters
    $stmt->bind_param(
        "ssssss",
        $firstName,
        $lastName,
        $email,
        $phone,
        $messageText,
        $randomFileName
    );

    // Execute query
    $stmt->execute();

    // Close statement
    $stmt->close();

} else {

    die("Database prepare failed: " . $conn->error);

}



    // -------------------------------

    // PHPMailer CONFIGURATION

    // -------------------------------

    $mail = new PHPMailer(true);



    try {



        $mail->isSMTP();

        $mail->Host = "odishacareerguidance.com";

        $mail->SMTPAuth = true;

        $mail->Username = "mocareerinfo@odishacareerguidance.com";

        $mail->Password = "yK(X2k8xs(SU";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL

        $mail->Port = 465;

        

        $mail->CharSet = 'UTF-8';     // IMPORTANT

        $mail->Encoding = 'base64';   // IMPORTANT



        // Sender

        $mail->setFrom("mocareerinfo@odishacareerguidance.com", "Website Feedback");



        // Receiver

        $mail->addAddress("odishacareerguidance@gmail.com");



        // Reply-to only if user email is provided

        if (!empty($email)) {

            $mail->addReplyTo($email, "$firstName $lastName");

        }



        // Attachment only if uploaded

        if (!empty($randomFileName) && file_exists($targetFile)) {

            $mail->addAttachment($targetFile);

        }



        // Email subject

        $mail->Subject = "📩 New Feedback Received [ENG]| $firstName ";





        // Email body

        $mail->isHTML(true);

        $mail->Body = "

        <table width='100%' cellpadding='0' cellspacing='0' border='0' 

               style='background:#e0e5ec;padding:40px 0;font-family:Arial,sans-serif;'>

            <tr>

                <td align='center'>

        

                    <!-- Centered Container -->

                    <table width='90%' cellpadding='0' cellspacing='0' border='0' 

                           style='max-width:600px;background:#ffffff;border-radius:20px;

                                  padding:30px; box-shadow:0 4px 15px rgba(0,0,0,0.15);'>

        

                        <tr>

                            <td align='center'>

                                <h2 style='color:#2d3436;font-size:28px;margin:0 0 20px 0;'>

                                    ⭐ New Feedback Submission

                                </h2>

                            </td>

                        </tr>

        

                        <tr>

                            <td>

                                <div style='background:#ffffff;padding:20px;border-radius:15px;

                                     border:1px solid #eee;'>

        

                                    <p style='font-size:16px;margin:0;'>

                                        <strong>👤 Name:</strong> " . ($firstNameSafe." ".$lastNameSafe ?: "Not provided") . "<br><br>

                                        <strong>📧 Email:</strong> " . ($emailSafe  ?: "Not provided") . "<br><br>

                                        <strong>📱 Phone:</strong> " . ($phoneSafe ?: "Not provided") . "

                                    </p>

        

                                    <hr style='border:0;border-top:1px solid #ddd;margin:20px 0;'>

        

                                    <p style='font-size:16px;margin:0 0 10px 0;'><strong>💬 Message:</strong></p>

        

                                    <div style='background:#f7f9fc;padding:15px;border-radius:12px;

                                        font-size:15px;line-height:1.6;color:#444;border:1px solid #e3e7ee;'>

                                        $messageSafe

                                    </div>

        

                                    <br>

                                    <p style='font-size:15px;color:#666;margin:0;'>

                                        📎 Attachment: " . ($randomFileName ?: "No file uploaded") . "

                                    </p>

        

                                </div>

                            </td>

                        </tr>

        

                    </table>

        

                </td>

            </tr>

        </table>

        ";





        $mail->send();

        $alertMessage = "Feedback sent successfully!";



    } catch (Exception $e) {

        $alertMessage = "Email failed: " . $mail->ErrorInfo;

    }



    echo "<script>alert('$alertMessage'); window.location='feedback.php';</script>";

}

?>

