<?php
namespace console\components;
use yii;
use console\components\CmdUtility;
use api\components\Utility;

/**
 * -Logger class
 * -to keep console activity log 
 */
class CmdLogger {

	/**
	 * error log
	 */
	public static function errorLog($title=null, $content=null){
		try{
			self::deleteOldLogFiles();
			$title = "LOG------------".$title."--------->".date("F j, Y, g:i a e").PHP_EOL;
			$eol = PHP_EOL."-------------------------".PHP_EOL;
			$log  = [$title , $content, $eol];
			$fileName = yii::getAlias('@log_path').'/cmderrorlog_'.date("j.n.Y").'.log';
			file_put_contents($fileName, $log, FILE_APPEND);
		}catch(\Exception $e){
			echo $e->__toString();
			CmdUtility::sendDevErrorsMail('cmderrorlog--->'.$title, $content .'<----->'. $e->__toString());
		}

	}

	/**
	 * simple log
	 */
	public static function log($title=null, $content=null){
		try{
			self::deleteOldLogFiles();
			$title = "LOG------------".$title."--------->".date("F j, Y, g:i a e").PHP_EOL;
			$eol = PHP_EOL."-------------------------".PHP_EOL;
			$log  = [$title , $content, $eol];
			$fileName = yii::getAlias('@log_path').'/cmdlog_'.date("j.n.Y").'.log';
			file_put_contents($fileName, $log, FILE_APPEND);
		}catch(\Exception $e){
			echo $e->__toString();
			CmdUtility::sendDevErrorsMail('cmdelog--->'.$title, $content .'<----->'. $e->__toString());
		}

	}


	private static function deleteOldLogFiles (){
		$files = glob(yii::getAlias('@log_path')."/*");
		$now   = time();
	  	foreach ($files as $file) {
		    if (is_file($file) && preg_match('/.+log_(?<d>.+)\.log$/', $file, $match)) {
		      	if ($now - filemtime($file) >= 60 * 60 * 24 * 5) { // 15 days
		        	unlink($file);
		      	}
		    }
	  	}
	}
		        
}