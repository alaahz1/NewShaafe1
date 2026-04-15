<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>My Fourwalls Account</title>
    </head>
    <body>
        <table align="center" width="730px" border="1" bordercolor="#034a8a" style="border-collapse:collapse;padding:50px">
            <tr bgcolor="#3a4358" height="35px"><td valign="middle" align="center" style="border-bottom:2px solid #02d4c0; padding:15px 0 10px 10px"><img src="<?= Yii::getAlias('@api_image'); ?>/logo-login.png" alt="logo" /></td></tr>
            <tr>
                <td  valign="top" style="padding:20px 20px">
                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px">Dear, <?= $templateData['name']; ?></p>
                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:15px; line-height:22px;">
                        To reset your password, you will need a reset token. Your reset token is <?= $templateData['reset_token']; ?>. Input
                        the token, create your desired password and click submit. Incase you encounter any
                        difficulty, please don't hesitate to contact us on info@myfourwalls.org.
                    </p>
                    <p style="font-family:Verdana, Geneva, sans-serif; font-size:18px; font-weight:bold;">
                        The Fourwalls Team 
                    </p>
                </td>
            </tr>
            <tr bgcolor="#3a4358" height="35px">
                <td style="padding:10px 20px; color:#FFF; font-size:12px; font-family:Verdana, Geneva, sans-serif;"> © 2016-2017 - fourwalls All rights reserved. 
                </td>
            </tr>
        </table>
    </body>
</html>
