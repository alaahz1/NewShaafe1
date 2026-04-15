<?php

namespace common\models\armageddon;

use common\models\armageddon\ArmageddonException;
use common\models\armageddon\Http\Request;

use Unirest\Request\Body;

/**
 * 
 */
class Armageddon
{
    
    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';

    /**
     * Create our armageddon API handler 
     *
     */
    public function __construct()
    {
        
    }

    /**
     * Make a call to register patient .
     *
     * @param array $body
     * @return armageddon\Http\Response
     */
    public function register($body)
    {

        $request = new Request("/register", Request::DEFAULT_HEADERS, $body);

        return $request->post();
    }

    /**
     * Make a call to authenticate patient .
     *
     * @param array $body
     * @return armageddon\Http\Response
     */
    public function authenticate($body)
    {

        $header = [
            "Accept" => "application/json",
            "Content-Type" => "application/x-www-form-urlencoded"
        ];

        $body = Request::queryString($body);

        $request = new Request("/authenticate", $header, $body);

        return $request->post();
    }

    
}
