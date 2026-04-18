<?php
session_start();
if (isset($_GET['otp'])) {
    $otp = $_GET['otp'];
    echo "<script>window.history.back()</script>";
} else {
    $otp = "Not found";
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3d.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OTP Verification</title>
    <style type="text/css">
        /* Basic CSS Reset for Email Clients */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        
        /* Mobile Specific Styles */
        @media only screen and (max-width: 600px) {
            .full-width { width: 100% !important; }
            .mobile-padding { padding: 0 20px !important; }
            .content-padding { padding: 30px 20px !important; }
            .text-center { text-align: center !important; }
        }
    </style>
</head>
<!-- Updated font-family to Roboto, with Arial and sans-serif as fallbacks -->
<body style="margin: 0; padding: 0; background-color: #F8F9FA; font-family: 'Roboto', Arial, sans-serif;">

    <!-- Outer Table (Full width container for background color) -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #F8F9FA;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                
                <!-- Content Container (Max width 500px, main template body) -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" class="full-width" style="max-width: 500px; background-color: #FFFFFF; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">

                    <!-- Header & Logo Section -->
                    <tr>
                        <!-- Added font-family to maintain consistency -->
                            <td align='center' style='padding: 40px 30px 20px 30px;'>
                            
                        <img src='https://gifftcard.com/assets/images/Gifftcard.com.png' 
                                             alt='Gift Logo' 
                                             width='220' 
                                             style='max-width: 100%; height: auto; display: block;' />
                        </td>
                        
                    </tr>

                    <!-- Main Message -->
                    <tr>
                        <!-- Added font-family to maintain consistency -->
                        <td align="center" class="mobile-padding" style="padding: 20px 40px 10px 40px; font-family: 'Roboto', Arial, sans-serif;">
                            <p style="font-size: 18px; line-height: 26px; color: #333333; margin: 0 0 15px 0; font-weight: 600;">
                                Your One-Time Verification Code
                            </p>
                            <p style="font-size: 16px; line-height: 24px; color: #555555; margin: 0;">
                                Use the code below to complete your login.
                            </p>
                        </td>
                    </tr>

                    <!-- OTP Code Box (MOST IMPORTANT SECTION) -->
                    <tr>
                        <td align="center" style="padding: 20px 40px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding: 20px; background-color: #F0F0F0; border: 1px dashed #DDDDDD; border-radius: 8px;">
                                        <!-- The actual OTP code. Monospace font for authenticity. -->
                                        <!-- Kept the monospace font for the code itself for security look, but updated the primary text in the template to Roboto -->
                                        <p style="font-size: 36px; color: #102E4A; margin: 0; font-weight: bold; letter-spacing: 5px; font-family: 'Lucida Console', Monaco, monospace;">
                                            <?php echo $otp; ?>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Instructions and Expiry -->
                    <tr>
                        <!-- Added font-family to maintain consistency -->
                        <td align="center" class="mobile-padding" style="padding: 0 40px 30px 40px; font-family: 'Roboto', Arial, sans-serif;">
                            <p style="font-size: 14px; line-height: 22px; color: #999999; margin: 0 0 15px 0;">
                                This code is valid for **10 minutes**. Please do not share this code with anyone for security reasons.
                            </p>
                            <!-- Security Warning -->
                            <p style="font-size: 14px; line-height: 22px; color: #DC3545; margin: 0; font-weight: bold;">
                                If you did not request this code, please ignore this email.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer Section -->
                    <tr>
                        <!-- Added font-family to maintain consistency -->
                        <td align="center" style="padding: 20px 40px; text-align: center; font-family: 'Roboto', Arial, sans-serif; font-size: 12px; line-height: 18px; color: #AAAAAA; border-top: 1px solid #EEEEEE;">
                            <p style="margin: 0;">
                                © 2025 Gifftcard. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
                <!-- End Content Container -->
            </td>
        </tr>
    </table>
    <!-- End Outer Table -->
</body>
</html>
