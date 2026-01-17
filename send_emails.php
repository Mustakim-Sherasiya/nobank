<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
require 'config.php';

function send_custom_email($to, $subject, $body, $type = 'user') {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        if ($type === 'admin') {
            $mail->Username = 'no.bank.no.rules@gmail.com';
            $mail->Password = 'xlmn ytrc mxhn kzxl';
        } else {
            $mail->Username = 'noreply.nobank.emails@gmail.com';
            $mail->Password = 'rjnv obve kxgm bujz';
        }

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($mail->Username, 'No Bank');
        $mail->addAddress($to);
        $mail->isHTML(true);

        // Enhanced HTML email template with animations and better styling
        $mail->Subject = $subject;
        $mail->Body = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>'.$subject.'</title>
            <style>
                @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap");
                
                body {
                    font-family: "Poppins", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 0;
                    background-color: #f5f7fa;
                }
                .email-container {
                    background: white;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
                    margin: 20px auto;
                    transition: transform 0.3s ease;
                }
                .email-container:hover {
                    transform: translateY(-2px);
                }
                .email-header {
                    background: linear-gradient(135deg, #16213e 0%, #0f3460 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                    position: relative;
                    overflow: hidden;
                }
                .email-header::before {
                    content: "";
                    position: absolute;
                    top: -50%;
                    right: -50%;
                    width: 200%;
                    height: 200%;
                    background: radial-gradient(circle, rgba(76,201,240,0.1) 0%, rgba(76,201,240,0) 70%);
                }
                .email-logo {
                    font-size: 28px;
                    font-weight: 700;
                    margin-bottom: 10px;
                    color: #4cc9f0;
                    position: relative;
                }
                .email-body {
                    padding: 30px;
                    background-color: #ffffff;
                }
                .email-footer {
                    text-align: center;
                    padding: 20px;
                    font-size: 13px;
                    color: #999;
                    background-color: #f5f5f5;
                    border-top: 1px solid #eee;
                }
                .button {
                    display: inline-block;
                    padding: 14px 28px;
                    background: linear-gradient(135deg, #4cc9f0 0%, #3aa8d8 100%);
                    color: white !important;
                    text-decoration: none;
                    border-radius: 8px;
                    font-weight: 600;
                    margin: 20px 0;
                    box-shadow: 0 4px 12px rgba(76,201,240,0.3);
                    transition: all 0.3s ease;
                }
                .button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 16px rgba(76,201,240,0.4);
                }
                .notice {
                    background-color: #fff8e1;
                    border-left: 4px solid #ffc107;
                    padding: 18px;
                    margin: 25px 0;
                    border-radius: 6px;
                    animation: fadeIn 0.5s ease;
                }
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .highlight-box {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    border-radius: 8px;
                    padding: 20px;
                    margin: 20px 0;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                }
                .signature {
                    font-style: italic;
                    color: #555;
                    margin-top: 30px;
                    border-top: 1px dashed #ddd;
                    padding-top: 15px;
                }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="email-header">
                    <div class="email-logo">NO BANK</div>
                    <h2 style="margin:0;position:relative;">'.$subject.'</h2>
                </div>
                
                <div class="email-body">
                    '.$body.'
                </div>
                
                <div class="email-footer">
                    <p>© '.date('Y').' No Bank. All rights reserved.</p>
                    <p>This is an automated message - please do not reply directly to this email.</p>
                </div>
            </div>
        </body>
        </html>
        ';

        // Enhanced plain text fallback
        $mail->AltBody = strip_tags(str_replace("<br>", "\n", str_replace("<br/>", "\n", $body)));

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email error: " . $mail->ErrorInfo);
        return false;
    }
}

// ✅ Enhanced admin deletion emails with better design
function notify_admin_deletion($deleted_email, $deleter_email) {
    // Email to the admin who is deleted
    $subject1 = "🔒 Access Revoked - No Bank Admin Panel";
    $body1 = '
        <p style="font-size:16px;">Dear Admin,</p>
        
        <div class="notice">
            <h3 style="margin-top:0;color:#d32f2f;">Important Notice</h3>
            <p style="margin-bottom:0;">Your access to the <strong>No Bank Admin Panel</strong> has been revoked by the Master Administrator.</p>
        </div>
        
        <p style="color:#555;">If you believe this was a mistake, please contact:</p>
        
        <div style="text-align:center;margin:25px 0;">
            <a href="mailto:no.bank.no.rules@gmail.com" class="button">
                ✉️ Contact Master Admin
            </a>
        </div>
        
        <div class="highlight-box">
            <p><strong>📧 Your Email:</strong> '.$deleted_email.'</p>
            <p><strong>🕒 Action Time:</strong> '.date("F j, Y, g:i a").'</p>
        </div>
        
        <div class="signature">
            <p>Regards,</p>
            <p><strong>Team No Bank</strong></p>
        </div>
    ';

    // Email to the master admin for confirmation log
    $subject2 = "✅ Admin Removed: ".substr($deleted_email, 0, strpos($deleted_email, '@'));
    $body2 = '
        <p style="font-size:16px;">Dear Master Admin,</p>
        
        <div class="highlight-box" style="background:#e8f5e9;border-left:4px solid #4caf50;">
            <h3 style="margin-top:0;color:#2e7d32;">Admin Removal Confirmation</h3>
            <p><strong>👤 Removed Admin:</strong> '.$deleted_email.'</p>
            <p><strong>🛠️ Action taken by:</strong> '.$deleter_email.'</p>
            <p><strong>⏰ Time:</strong> '.date("F j, Y, g:i a").'</p>
        </div>
        
        <p style="color:#555;">This action has been logged in the system records.</p>
        
        <div style="margin:25px 0;text-align:center;">
            <a href="" class="button" style="background:linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);">
                This is a confirmation notice from the No Bank admin system
            </a>
        </div>
        
        <div class="signature">
            <p>Regards,</p>
            <p><strong>No Bank Security System</strong></p>
        </div>
    ';

    // Send email to removed admin
    send_custom_email($deleted_email, $subject1, $body1, 'user');

    // Send email to master admin
    send_custom_email('no.bank.no.rules@gmail.com', $subject2, $body2, 'admin');
}