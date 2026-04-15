<?php

namespace common\models\flutterwave;

use common\models\flutterwave\FlutterWaveException;
use common\models\flutterwave\Http\Request;

use Unirest\Request\Body;

/**
 * 
 */
class FlutterWave
{
    /**
     * public_key of flutterwave.
     *
     * @var string
     */
    private $PublicKey;

    /**
     * secret_key of flutterwave.
     *
     * @var string
     */
    private $SecretKey;



    /**
     * Create our flutterwave API handler with the required
     * API credentials.
     *
     * @param string $PublicKey
     * @param string $SecretKey
     */
    public function __construct($PublicKey, $SecretKey)
    {
        $this->PublicKey = $PublicKey;
        $this->SecretKey = $SecretKey;

        Request::setCredential($this->PublicKey, $this->SecretKey);
    }

    /**
     * Make a call to create payment .
     *
     * @param array $body
     * @return ccemr\Http\Response
     */
    public function createPayment($body)
    {
        $body = Request::json($body);

        $request = new Request("/hosted/pay", Request::DEFAULT_HEADERS, $body);

        return $request->post();
    }

    /**
     * Make a call to verify payment request.
     *
     * @param array $body
     * @return ccemr\Http\Response
     */
    public function verifyPayment($body)
    {
        $body = Request::json($body);

        $request = new Request("/verify", Request::DEFAULT_HEADERS, $body);

        return $request->post();
    }
}
