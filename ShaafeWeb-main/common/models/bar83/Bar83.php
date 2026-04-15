<?php

namespace common\models\bar83;

use common\models\bar83\Bar83Exception;
use common\models\bar83\Http\Request;

use Unirest\Request\Body;

/**
 * 
 */
class Bar83
{
    
    /**
     * Our API username.
     *
     * @var string
     */
    private $ClientKey;

    /**
     * Create our 83bar API handler 
     *
     */
    public function __construct($ClientKey)
    {
        $this->ClientKey = $ClientKey;
    }


    /**
     * Make a call to update appointment status .
     *
     * @param array $body
     * @return bar83\Http\Response
     */
    public function appointments($body)
    {

        $header = [
            "HTTP-X-CLIENT-KEY" => $this->ClientKey,
            "Content-Type" => "application/json"
        ];

        $body = Request::json($body);

        $request = new Request("/careclix/appointments", $header, $body);

        return $request->post();
    }

    
}
