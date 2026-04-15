<?php 
namespace common\models;
use Yii;
use yii\helpers\StringHelper;

/**
 * Custom security class set of method to handle security related task   
 */
class Securities extends \yii\base\Security
{
	/**
	 * used to generate password hash
	 * include salt 
	 */
	public function generatePasswordHash($password, $cost = null)
    {
        if ($cost === null) {
            $cost = $this->passwordHashCost;
        }

        if (function_exists('password_hash')) {
            /* @noinspection PhpUndefinedConstantInspection */
            $options['cost'] = $cost;
            # calling getPhpVersion function because password_hash()'s  salt option deprecated in latest version of php
            if(!($this->getPhpVersion() >= 7)){
            	$options['salt'] = $this->generateSalt($cost);	
            }
            return password_hash($password, PASSWORD_BCRYPT, $options);
        }

        $salt = $this->generateSalt($cost);
        $hash = crypt($password, $salt);
        // strlen() is safe since crypt() returns only ascii
        if (!is_string($hash) || strlen($hash) !== 60) {
            throw new Exception('Unknown error occurred while generating hash.');
        }

        return $hash;
    }

    /**
     * used to get current version of php 
     * @return base version 5|7|0
     */
    private function getPhpVersion(){
    	try {
			$version = explode('.', PHP_VERSION);
			return $version[0];
    	}catch(\Exception $e){
    		return 0;
    	}
    }
}