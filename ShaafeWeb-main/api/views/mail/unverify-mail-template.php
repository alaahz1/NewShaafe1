<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Fourwalls Verify/Unverify</title>
    </head>
    <body>
        <table align="center" width="730px" height="300px" style="border-collapse:collapse;padding:50px; border:solid 1px #f16a43">  
            <tr bgcolor="#3a4358" height="35px"><td valign="middle" align="center" style="border-bottom:2px solid #02d4c0; padding:15px 0 10px 10px"><img src="<?= Yii::getAlias('@api_image'); ?>/logo-login.png" alt="logo" /></td></tr>


            <tr>
                <td style="padding:10px 20px">

                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:24px; font-weight:bold; text-align:center;">VERIFICATION WAS UNSUCCESSFUL</p>
                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:15px"><strong>Dear <?= $templateData['name']; ?></strong></p>

                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:15px; line-height:22px;"> Unfortunately, we are unable to verify your details at this point. This can be due to either incomplete details, your ID doesn't meet our requirements or your registering with the wrong school . However the case, we are not giving up on 'you' just yet. We will still love to have you on our platform. Please re-verify your details in the settings option on the app. If you are not verified within the next 1hour, please send a mail to Info@myfourwalls.org and we will be happy to sort you out. Sorry for any inconveniences this may have caused you.
                    </p>

                </td>
            </tr>
            <tr>
                <td style="padding:10px 20px">   
                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:18px; font-weight:bold;">
                        The Fourwalls Team
                    </p>
                </td></tr>

            <tr bgcolor="#3a4358" height="35px">
                <td style="padding:10px 20px; color:#FFF; font-size:12px; font-family:Verdana, Geneva, sans-serif;"> © 2016-2017 - fourwalls All rights reserved. 
                </td>

            </tr>


        </table>
    </body>
</html>