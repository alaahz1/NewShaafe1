INSTALLATION
------------
### Install composer to update vendor folder in root directory

 $ composer install 

If you do not have [Composer](http://getcomposer.org/), you may install it by following the instructions
install : 
https://getcomposer.org/doc/03-cli.md#install


CHANGE FOLDER NAME FROM INDEX
-----------------------------

### Change folder name "shaafe" form index.html line no. 5
``` html
<base href="/shaafe/">
```
Path : app/index.html



DATA BASE CONFIGURE
===================
## Setup database

Create database shaafe<br/>
Import api/web/shaafe.sql

## Configure .env file (rename .env.example to .env)

Path : /.env

``` php
APP_NAME=Appname
APP_ENV=local
APP_DEBUG=true
APP_LOG_LEVEL=debug
APP_URL=http://localhost/projectdir

#-------url and dir *required
BASE_URL=http://localhost/projectdir
DIR_PATH=/var/www/html/projectdir

# db details *required
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_name //change db name 
DB_USERNAME=root
DB_PASSWORD=


# aws common\config\params.php *required
AWS_KEY=
AWS_SECRET_KEY=
BUCKET_NAME=

# jwt common\config\params.php *required
JWT_SECRET_KEY=
JWT_ALGO=
JWT_ENCRYPT_KEY=
	

# Twillio common\config\main-local.php
TWILLIO_SID=
TWILLIO_TOKEN=

# sendgrid common\config\main-local.php
SENDGRID_USERNAME=
SENDGRID_PASSWORD= 

# ffmpeg \api\config\bootstrap.php
FFMPEG_URL=ffmpeg
 

# gcm api\config\main-local.php
GCM_API_KEY=
COOKIE_VALIDATION_KEY=queTAwlFlbs0zYpcGVm6rz6QcTBhqwKz

# swiftmailer api\config\main.php
SWIFTMAILER_HOST=
SWIFTMAILER_USERNAME=
SWIFTMAILER_PASSWORD=
```


START WEBRTC SIGNALING SERVER
----------------------

# Required
node.js
## install npm library and start signaling server in prortc folder

$ cd prortc <br/>
$ npm install<br/>
$ node io.js<br/>

$ cd app <br/>
$ CMD: install npm <br/>
$ CMD: install bower <br/>


CHECK ANGULAR CONFIGURATION FILE
---------------------------

check socket port from config.js 
 
socketUrl: 'http://localhost:3100',

change base url in config.js 
 
var base_url = 'http://localhost/shaafe/';

Path : app/config.js


GETTING STARTED
---------------

Admin Url: http://localhost/shaafe/admin

username: admin 
password: admin123
