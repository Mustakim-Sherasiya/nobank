<?php
 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
 function send_otp_email($to_email, $otp_code, $purpose, $custom_message = '') {
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/PHPMailer/src/Exception.php';

    $mail = new PHPMailer(true);

    try {
        // Set email credentials based on purpose
        if ($purpose === 'admin_register' || $purpose === 'new_admin_approval') {
            $from_email = 'no.bank.no.rules@gmail.com';
            $app_password = 'xlmn ytrc mxhn kzxl';
        } else {
            $from_email = 'nobank.users@gmail.com';
            $app_password = 'trcs inpv jroz nqlt';
        }

        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $from_email;
        $mail->Password   = $app_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom($from_email, 'No Bank');
        $mail->addAddress($to_email);

        // Email content with enhanced design
   $email_design = '
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap");
        
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            margin: 0;
            padding: 20px;
            color: #2d3748;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .header {
            background: linear-gradient(135deg, #16213e 0%, #0f3460 100%);
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            
        }
        .header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(76,201,240,0.1) 0%, transparent 70%);
            animation: pulse 8s infinite linear;
        }
        @keyframes pulse {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .header h1 {
            color: white;
            margin: 15px 0 0 0;
            font-size: 28px;
            font-weight: 700;
            position: relative;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        

        .content {
            padding: 40px;
        }
        .otp-container {
            margin: 30px 0;
            perspective: 1000px;
        }
        .otp-box {
            background: linear-gradient(135deg, #f0f8ff 0%, #e1f0ff 100%);
            border: none;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            color: #16213e;
            letter-spacing: 5px;
            box-shadow: 0 5px 15px rgba(76, 201, 240, 0.2);
            transform-style: preserve-3d;
            animation: flipIn 0.8s ease-out forwards;
            position: relative;
            overflow: hidden;
        }
        @keyframes flipIn {
            0% { transform: rotateX(-90deg); opacity: 0; }
            100% { transform: rotateX(0deg); opacity: 1; }
        }
        .otp-box::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4cc9f0 0%, #3a7bd5 100%);
        }
        .purpose-badge {
            display: inline-block;
            background: linear-gradient(90deg, #4cc9f0 0%, #3a7bd5 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }
        .message {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .warning {
            background: #fff8f0;
            border-left: 4px solid #f0ad4e;
            padding: 15px;
            border-radius: 0 8px 8px 0;
            margin: 25px 0;
            font-size: 14px;
        }
        .footer {
            background: #f8f9fa;
            padding: 25px;
            text-align: center;
            font-size: 13px;
            color: #718096;
            border-top: 1px solid #edf2f7;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            width: 36px;
            height: 36px;
            background: #edf2f7;
            border-radius: 50%;
            text-align: center;
            line-height: 36px;
            color: #4cc9f0;
            text-decoration: none;
            transition: all 0.3s;
        }
        .social-links a:hover {
            background: #4cc9f0;
            color: white;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo"></div>
            <h1>𝐍ⱺ 𝐁α𐓣𝗄</h1>
            <h1>Security Verification</h1>
        </div>
        
        <div class="content">
            ' . ($custom_message ? '<div class="message">' . $custom_message . '</div>' : '') . '
            
            <div class="purpose-badge">' . ucfirst(str_replace('_', ' ', $purpose)) . '</div>
            
            <p class="message">Your one-time verification code is:</p>
            
            <div class="otp-container">
                <div class="otp-box">' . $otp_code . '</div>
            </div>
            
            <div class="warning">
                ⚠️ <strong>Important:</strong> This code will expire in 10 minutes. Never share this code with anyone.
            </div>
            
            <p class="message">If you didn\'t request this, please ignore this message.</p>
        </div>
        
        <div class="footer">
           
            <div class="social-links">
                <a href="#">🔒</a>
                <a href="#">🛡️</a>
                <a href="#">📱</a>
                <a href="#">✉️</a>
            </div>
             © ' . date('Y') . ' <strong>No Bank</strong>. All rights reserved.<br>
            <span style="color: #4cc9f0;">𝐓𝖾αꭑ 𝐍ⱺ 𝐁α𐓣𝗄</span>
        </div>
    </div>
</body>
</html>';

        $mail->isHTML(true);
        $mail->Subject = "Your No Bank OTP for " . ucfirst(str_replace('_', ' ', $purpose));
        $mail->Body    = $email_design;
        $mail->AltBody = "Your OTP Code: $otp_code\nThis OTP is for $purpose and will expire in 10 minutes.";

        // Debugging (remove in production)
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = function($str, $level) {
            file_put_contents(__DIR__ . '/smtp_debug.log', "$level: $str\n", FILE_APPEND);
        };

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        file_put_contents(__DIR__ . '/mail_errors.log', date('Y-m-d H:i:s') . " - " . $mail->ErrorInfo . "\n", FILE_APPEND);
        return false;
    }
}
?> 



<!-- LOGO DESIGN BUT NOT PERFECT ==========================================================
.logo {
                 width: 80px;
                 height: 80px;
                 margin: 0 auto 15px;
                 background: #4cc9f0;
                 border-radius: 50%;
                 display: grid;
                 place-items: center;
                 color: white;
                 font-weight: 700;
                 font-size: 28px;
                 font-family: "Poppins", sans-serif;
                 line-height: 1;
                 box-shadow: 0 4px 20px rgba(76, 201, 240, 0.4);
             } -->




<!--    OLD MAIN DESIGN =======================================================-->
<!-- 
// Email content with enhanced design
        $email_design = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { 
                    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                    background-color: #f5f7fa;
                    margin: 0;
                    padding: 0;
                    color: #333;
                }
                .container {
                    max-width: 600px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 10px;
                    overflow: hidden;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                }
                .header {
                    background-color: #16213e;
                    padding: 25px;
                    text-align: center;
                }
                .header h1 {
                    color: #4cc9f0;
                    margin: 0;
                    font-size: 24px;
                }
                .content {
                    padding: 30px;
                }
                .otp-box {
                    background-color: #f0f8ff;
                    border: 2px dashed #4cc9f0;
                    border-radius: 8px;
                    padding: 20px;
                    text-align: center;
                    margin: 25px 0;
                    font-size: 28px;
                    font-weight: bold;
                    color: #16213e;
                    letter-spacing: 3px;
                }
                .footer {
                    background-color: #f0f2f5;
                    padding: 15px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                }
                .purpose-badge {
                    display: inline-block;
                    background-color: #4cc9f0;
                    color: white;
                    padding: 5px 10px;
                    border-radius: 20px;
                    font-size: 12px;
                    margin-bottom: 15px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>No Bank Security Verification</h1>
                </div>
                <div class="content">
                    ' . ($custom_message ? "<p>$custom_message</p>" : "") . '
                    <div class="purpose-badge">' . ucfirst(str_replace('_', ' ', $purpose)) . '</div>
                    <p>Your verification code is:</p>
                    <div class="otp-box">' . $otp_code . '</div>
                    <p style="font-size: 14px; color: #666;">This code will expire in 10 minutes.</p>
                    <p style="font-size: 14px;">If you didn\'t request this, please ignore this email.</p>
                </div>
                <div class="footer">
                    © ' . date('Y') . ' No Bank. All rights reserved.<br>
                    𝐓𝖾αꭑ 𝐍ⱺ 𝐁α𐓣𝗄
                </div>
            </div>
        </body>
        </html>'; -->