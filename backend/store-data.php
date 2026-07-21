<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
include "../admin/dbconn.php";

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid Request");
}

// CSRF Validation
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    exit("CSRF validation failed.");
}

$option = filter_input(INPUT_POST, 'tab', FILTER_VALIDATE_INT);

if ($option === false || $option === null) {
    exit("Invalid Request");
}
    $errmsg = "";

    $data = array();

   if($option == 100)
{
   $career_name = trim($_POST['career_name']);
$page_name   = trim($_POST['page_name']);

$stmt = $conn->prepare(
"INSERT INTO career_save_details
(career_name,page_from)
VALUES (?,?)"
);

$stmt->bind_param("ss", $career_name, $page_name);

$stmt->execute();

if($stmt->affected_rows > 0){

        // ---------------------------
        // SEND EMAIL
        // ---------------------------
        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();
            $mail->Host       = 'odishacareerguidance.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mocareerinfo@odishacareerguidance.com';
            $mail->Password   = 'yK(X2k8xs(SU';
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom('mocareerinfo@odishacareerguidance.com', 'Odisha Career Guidance');
            $mail->addAddress('odishacareerguidance@gmail.com');

            $mail->isHTML(true);
            $mail->Subject = "📩 New Submission |  strengths and weakness | [ENG]";

            $mail->Body = '
            <table width="100%" cellpadding="0" cellspacing="0" style="font-family:Arial;background:#f4f6f9;padding:30px;">
                <tr>
                    <td align="center">

                        <table width="600" style="background:#fff;border-radius:12px;padding:25px;box-shadow:0 4px 10px rgba(0,0,0,0.08);">

                            <tr>
                                <td align="center">
                                    <h2 style="margin:0;color:#2c3e50;">📩 New  strengths and weakness Response</h2>
                                    <p style="color:#7f8c8d;margin-top:5px;">
                                        A new submission has arrived.
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td>

                                    <table width="100%" style="background:#f9fafc;border-radius:10px;padding:20px;border:1px solid #e6e9ef;">

                                     

                                        <tr>
                                            <td style="padding-top:15px;">
                                                <span style="font-size:16px;color:#2c3e50;">'.$career_name.'</span>
                                            </td>
                                        </tr>

                                    </table>

                                </td>
                            </tr>

                            <tr>
                                <td align="center" style="padding-top:25px;">
                                    <p style="font-size:13px;color:#95a5a6;">
                                        OdishaCareerGuidance.com • Automatic Notification
                                    </p>
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>
            </table>';

            $mail->send();

            echo "1";

        } catch (Exception $e) {
            echo "0";
        }

                $stmt->close();

    } else {
        echo "0";
    }
}

   if ($option == 101) {

$career_name = $_POST['career_name'] ?? [];
    if (is_array($career_name) && !empty($career_name)) {

        $page_name = "Explore Your Interest";

        // ---------------------------
        // SAVE TO DATABASE
        // ---------------------------
        $stmt = $conn->prepare("INSERT INTO career_save_details (career_name, page_from) VALUES (?, ?)");
        $stmt->bind_param("ss", $c_name, $page_name);

        foreach ($career_name as $c_name) {
            $stmt->execute();
        }

        $stmt->close();

        // ---------------------------
        // SEND EMAIL
        // ---------------------------
        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();
            $mail->Host       = 'odishacareerguidance.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mocareerinfo@odishacareerguidance.com';
            $mail->Password   = 'yK(X2k8xs(SU';
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom('mocareerinfo@odishacareerguidance.com', 'Odisha Career Guidance');
            $mail->addAddress('odishacareerguidance@gmail.com');

            $mail->isHTML(true);
            $mail->Subject = "🎯 New Submission | Explore Your Interest|[ENG]";

            $careerList = "";
            foreach ($career_name as $career) {
              $careerList .= "<li>" . htmlspecialchars($career, ENT_QUOTES, 'UTF-8') . "</li>";         
                 }

            $mail->Body = '
            <table width="100%" cellpadding="0" cellspacing="0" style="font-family:Arial;background:#f4f6f9;padding:30px;">
                <tr>
                    <td align="center">

                        <table width="600" style="background:#fff;border-radius:12px;padding:25px;box-shadow:0 4px 10px rgba(0,0,0,0.08);">

                            <tr>
                                <td align="center">
                                    <h2 style="margin:0;color:#2c3e50;">🎯 Explore Your Interest</h2>
                                    <p style="color:#7f8c8d;margin-top:5px;">
                                        A new career interest response has arrived.
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td>

                                    <table width="100%" style="background:#f9fafc;border-radius:10px;padding:20px;border:1px solid #e6e9ef;">

                                      

                                        <tr>
                                            <td style="padding-top:15px;">
                                                <strong style="color:#34495e;">Selected Careers:</strong>
                                                <ul style="margin-top:10px;padding-left:20px;color:#2c3e50;font-size:16px;">
                                                    ' . $careerList . '
                                                </ul>
                                            </td>
                                        </tr>

                                    </table>

                                </td>
                            </tr>

                            <tr>
                                <td align="center" style="padding-top:25px;">
                                    <p style="font-size:13px;color:#95a5a6;">
                                        OdishaCareerGuidance.com • Automatic Notification
                                    </p>
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>
            </table>';

            $mail->send();

            echo "1";

        } catch (Exception $e) {
            echo "0";
        }

    } else {
        echo "0";
    }
}


    if($option == 400)
{
$option_name = trim($_POST['option_name']);
    // Get user IP
    $user_ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $conn->prepare("INSERT IGNORE INTO chatbot_tracking (option_name, user_ip) VALUES (?, ?)");
    $stmt->bind_param("ss", $option_name, $user_ip);

    if($stmt->execute()){
        echo "1";
    } else {
        echo "0";
    }

    $stmt->close();
}

?>