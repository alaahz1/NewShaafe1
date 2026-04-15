<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>My Fourwalls Account</title>
    </head>
    <body>
        <table align="center" width="730px" border="1" bordercolor="#034a8a" style="border-collapse:collapse;padding:50px">           
            <tr bgcolor="#F5F4F2">
                <td valign="middle" align="center" style="border-bottom:2px solid #f8af50; padding:15px 0"><img width="100" src="<?= Yii::getAlias('@api_image'); ?>/logo-login.png" alt="logo" /></td>
            </tr>
            <tr><td  valign="top" style="padding:20px 20px">
                    <h2 style="font-family:Tahoma, Geneva, sans-serif">Reset Your Fourwalls Account Password</h2>               
                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px">Dear, <?= $templateData['name']; ?></p>

                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px">Welcome to Fourwalls</p>

                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px">To reset your Fourwalls account password please <a href="<?= $templateData['link']; ?>">click here</a>. Resetting your account password is quick and easy.
                    <p style="font-family:Tahoma, Geneva, sans-serif;font-size:14px;margin:6px 0px">Yours sincerely  <br>
                        Team Fourwalls <br>
                       
                    </p>
                  </td></tr>
            <tr bgcolor="#034a8a">
                <td  style="padding:10px 20px;font-family:Tahoma, Geneva, sans-serif; color:#ccc; text-align:center; font-size:12px"><span>©2016 Copyright</span></td>
            </tr>
        </table>
    </body>
</html>
