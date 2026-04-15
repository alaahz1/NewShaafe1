<?php

namespace common\models\c2mdemr;

use common\models\c2mdemr\C2mdEmrException;
use common\models\c2mdemr\Http\Request;

use Unirest\Request\Body;

/**
 * 
 */
class C2mdEmr
{
    /**
     * Our API username.
     *
     * @var string
     */
    private $UserName;

    /**
     * The password of c2mdemr.
     *
     * @var string
     */
    private $Password;

    const GENDER_MALE = 'Male';
    const GENDER_FEMALE = 'Female';

    const SUFFIX_MALE = 'Mr';
    const SUFFIX_FEMALE = 'Ms';

    const VISIT_TYPE = 'New';
    const REFERRED_BY = '';

    const EMR_TYPE = 'c2mdemr';


    /**
     * Create our c2mdemr API handler with the required
     * API credentials.
     *
     * @param string $UserName
     * @param string $Password
     */
    public function __construct($UserName, $Password)
    {
        $this->UserName = $UserName;
        $this->Password = $Password;

        Request::setCredential($this->UserName, $this->Password);

    }

    /**
     * Make a call to add patient .
     *
     * @param array $body
     * @return c2mdemr\Http\Response
     */
    public function addPatient($body)
    {
        $body = Request::json($body);

        $request = new Request("/Patient", Request::DEFAULT_HEADERS, $body);

        return $request->post();
    }

    /**
     * Make a call to update patient .
     *
     * @param array $body
     * @return c2mdemr\Http\Response
     */
    public function updatePatient($body)
    {
        $body = Request::json($body);

        $request = new Request("/Patient", Request::DEFAULT_HEADERS, $body);

        return $request->post();
    }

    
}
