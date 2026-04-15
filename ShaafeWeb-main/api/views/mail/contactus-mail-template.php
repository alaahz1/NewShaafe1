<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Fourwalls Contact us</title>
    </head>
    <body>
        <table align="center" width="730px" border="1" bordercolor="#034a8a" style="border-collapse:collapse;padding:50px">           
            <tr bgcolor="#F5F4F2">
               <td valign="middle" align="center" style="border-bottom:2px solid #f8af50; padding:15px 0"><img width="100" src="<?= Yii::getAlias('@api_image'); ?>/logo-login.png" alt="logo" /></td>
            </tr>
            <tr><td  valign="top" style="padding:20px 20px">
                    <h2 style="font-family:Tahoma, Geneva, sans-serif">From</h2>               
                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px"> <?php echo $templateData['email']; ?></p>
                    
                    <h2 style="font-family:Tahoma, Geneva, sans-serif">Subject</h2>

                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px"><?php echo $templateData['subject']; ?></p>
                    
                    <h2 style="font-family:Tahoma, Geneva, sans-serif">Content</h2>

                    <p style="font-family:Tahoma, Geneva, sans-serif; font-size:14px;margin:6px 0px"><?php echo $templateData['content']; ?></p>
                    
                  </td></tr>
            <tr bgcolor="#034a8a">
                <td  style="padding:10px 20px;font-family:Tahoma, Geneva, sans-serif; color:#ccc; text-align:center; font-size:12px"><span>©2016 Copyright</span></td>
            </tr>
        </table>
    </body>
</html>
