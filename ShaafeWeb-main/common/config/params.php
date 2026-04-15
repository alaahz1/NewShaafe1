<?php
return [
    'adminEmail'                    => 'admin@alshafe.com',
    'supportEmail'                  => 'admin@alshafe.com',
    'user.passwordResetTokenExpire' => 3600,
      
    'cmsOrgImage'                   => '../../api/web/upload/cms-image/original/',
    'cmsOrgDir'                     => '../../api/web/upload/cms-image/original/',
    'cmsThumbDir'                   => '../../api/web/upload/cms-image/thumb/',
    'cmsThumbImage'                 => '/api/web/upload/cms-image/thumb/',
    'cms250*250Dir'                 => '../../api/web/upload/cms-image/thumb250/',
    'cms250Image'                   => 'api/web/upload/cms-image/thumb250/',
    'cms500*500Dir'                 => '../../api/web/upload/cms-image/thumb500/',
    'cms500Image'                   => 'api/web/upload/cms-image/thumb500/',
    'bucketName'                    => $_ENV['BUCKET_NAME'],
    'aws_key'                       => $_ENV['AWS_KEY'],
    'aws_secret_key'                => $_ENV['AWS_SECRET_KEY'],
    'jwt_secret_key'                => $_ENV['JWT_SECRET_KEY'],
    'jwt_algo'                      => $_ENV['JWT_ALGO'],
    'encrypt_key'                   => $_ENV['JWT_ENCRYPT_KEY']
];
