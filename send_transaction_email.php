<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/PHPMailer/src/Exception.php';

/**
 * Sends beautifully designed transaction emails with scenario-specific messaging
 */
function send_transaction_email($to_email, $subject, $transaction_details, $scenario = 'default') {
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration (unchanged)
        $from_email = 'nobanktransactions@gmail.com';
        $app_password = 'vnqv owfb kdog bctj';
        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $from_email;
        $mail->Password = $app_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email headers
        $mail->setFrom($from_email, 'No Bank – Transaction Alert');
        $mail->addAddress($to_email);
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // Customize messages based on scenario
        $security_notice = '';
        $action_button = '';
        
        switch($scenario) {
            case 'sender':
                $security_notice = "<p>If you did not initiate this transaction, please contact our support immediately.</p>";
                $action_button = '<a href="https://nobank.com/support" class="button">Contact Support</a>';
                break;
                
            case 'receiver':
                $security_notice = "<p>This transaction has been credited to your account.</p>";
                $action_button = '<a href="https://nobank.com/account" class="button">View Account</a>';
                break;
                
            case 'card_blocked':
                $security_notice = "<div class='notice'>Your card has been temporarily blocked for security reasons. Please contact support to verify your identity.</div>";
                $action_button = '<a href="https://nobank.com/unblock" class="button">Unblock Card</a>';
                break;
                
            case 'card_unblocked':
                $security_notice = "<div class='success'>Your card has been unblocked successfully. You may now use it normally.</div>";
                $action_button = '<a href="https://nobank.com/account" class="button">View Account</a>';
                break;
                
            default:
                $security_notice = "<p>Please review this transaction for accuracy.</p>";
                $action_button = '<a href="https://nobank.com/support" class="button">Contact Support</a>';
        }

        $mail->Body = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>'.$subject.'</title>
            <style>
                body { font-family: "Segoe UI", Roboto, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
                .email-container { border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
                .email-header { background-color: #16213e; color: white; padding: 20px; text-align: center; }
                .email-body { padding: 25px; background-color: #ffffff; }
                .transaction-card { background: #f8f9fa; border-radius: 8px; padding: 20px; margin: 20px 0; border-left: 4px solid #4cc9f0; }
                .notice { background-color: #fff8e1; border-left: 4px solid #ffc107; padding: 15px; margin: 15px 0; }
                .success { background-color: #e8f5e9; border-left: 4px solid #4caf50; padding: 15px; margin: 15px 0; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4cc9f0; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 15px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #999; background-color: #f5f5f5; }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="email-header">
                    <div class="email-logo">NO BANK</div>
                    <div>'.$subject.'</div>
                </div>
                
                <div class="email-body">
                    <h2 style="color: #16213e;">Hello Valued Customer,</h2>
                    <p>Here are your transaction details:</p>
                    
                    <div class="transaction-card">
                        '.$transaction_details.'
                    </div>
                    
                    '.$security_notice.'
                    '.$action_button.'
                </div>
                
                <div class="footer">
                    <p>© '.date('Y').' No Bank. All rights reserved.</p>
                    <p>This is an automated message - please do not reply directly to this email.</p>
                </div>
            </div>
        </body>
        </html>
        ';

        $mail->AltBody = "Transaction Notification\n\n".strip_tags($transaction_details)."\n\n".strip_tags($security_notice);
        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Transaction Email Error: ".$mail->ErrorInfo);
        return false;
    }
}






/**
 * Sends beautifully designed transaction emails
 */
// function send_transaction_email($to_email, $subject, $transaction_details) {
//     $mail = new PHPMailer(true);

//     try {
//         // SMTP Configuration (unchanged)
//         $from_email = 'nobanktransactions@gmail.com';
//         $app_password = 'vnqv owfb kdog bctj';
        
//         $mail->isSMTP();
//         $mail->Host = 'smtp.gmail.com';
//         $mail->SMTPAuth = true;
//         $mail->Username = $from_email;
//         $mail->Password = $app_password;
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//         $mail->Port = 587;

//         // Email headers
//         $mail->setFrom($from_email, 'No Bank – Transaction Alert');
//         $mail->addAddress($to_email);
//         $mail->isHTML(true);
//         $mail->Subject = $subject;

//         // ==============================================
//         // 🎨 BEAUTIFUL EMAIL TEMPLATE
//         // ==============================================
//         $mail->Body = '
//         <!DOCTYPE html>
//         <html lang="en">
//         <head>
//             <meta charset="UTF-8">
//             <meta name="viewport" content="width=device-width, initial-scale=1.0">
//             <title>Transaction Notification</title>
//             <style>
//                 body {
//                     font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
//                     line-height: 1.6;
//                     color: #333;
//                     max-width: 600px;
//                     margin: 0 auto;
//                     padding: 20px;
//                 }
//                 .email-container {
//                     border: 1px solid #e0e0e0;
//                     border-radius: 8px;
//                     overflow: hidden;
//                     box-shadow: 0 4px 12px rgba(0,0,0,0.1);
//                 }
//                 .email-header {
//                     background-color: #16213e;
//                     color: white;
//                     padding: 20px;
//                     text-align: center;
//                 }
//                 .email-logo {
//                     font-size: 24px;
//                     font-weight: bold;
//                     margin-bottom: 10px;
//                 }
//                 .email-body {
//                     padding: 25px;
//                     background-color: #ffffff;
//                 }
//                 .transaction-card {
//                     background: #f8f9fa;
//                     border-radius: 8px;
//                     padding: 20px;
//                     margin: 20px 0;
//                     border-left: 4px solid #4cc9f0;
//                 }
//                 .transaction-detail {
//                     display: flex;
//                     justify-content: space-between;
//                     margin-bottom: 10px;
//                     padding-bottom: 10px;
//                     border-bottom: 1px solid #eee;
//                 }
//                 .detail-label {
//                     font-weight: 600;
//                     color: #555;
//                 }
//                 .detail-value {
//                     font-weight: 500;
//                 }
//                 .amount {
//                     font-size: 24px;
//                     font-weight: bold;
//                     color: #16213e;
//                     text-align: center;
//                     margin: 20px 0;
//                 }
//                 .footer {
//                     text-align: center;
//                     padding: 20px;
//                     font-size: 12px;
//                     color: #999;
//                     background-color: #f5f5f5;
//                 }
//                 .button {
//                     display: inline-block;
//                     padding: 12px 24px;
//                     background-color: #4cc9f0;
//                     color: white;
//                     text-decoration: none;
//                     border-radius: 6px;
//                     font-weight: 600;
//                     margin: 15px 0;
//                 }
//             </style>
//         </head>
//         <body>
//             <div class="email-container">
//                 <div class="email-header">
//                     <div class="email-logo">NO BANK</div>
//                     <div>Transaction Notification</div>
//                 </div>
                
//                 <div class="email-body">
//                     <h2 style="color: #16213e;">Hello Valued Customer,</h2>
//                     <p>Here are the details of your recent transaction:</p>
                    
//                     <div class="transaction-card">
//                         ' . $transaction_details . '
//                     </div>
                    
//                     <p>If you did not initiate this transaction, please contact our support immediately.</p>
                    
//                     <a href="https://nobank.com/support" class="button">Contact Support</a>
//                 </div>
                
//                 <div class="footer">
//                     <p>© ' . date('Y') . ' No Bank. All rights reserved.</p>
//                     <p>This is an automated message - please do not reply directly to this email.</p>
//                 </div>
//             </div>
//         </body>
//         </html>
//         ';

//         // Plain text version for email clients that don't support HTML
//         $mail->AltBody = "Transaction Notification\n\n" . strip_tags($transaction_details) . "\n\n";

//         $mail->send();
//         return true;

//     } catch (Exception $e) {
//         error_log("Transaction Email Error: " . $mail->ErrorInfo);
//         file_put_contents(__DIR__ . '/mail_errors.log', date('Y-m-d H:i:s') . " - TRANSACTION - " . $mail->ErrorInfo . "\n", FILE_APPEND);
//         return false;
//     }
// }