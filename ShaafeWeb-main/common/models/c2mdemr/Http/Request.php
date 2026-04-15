<?php

namespace common\models\c2mdemr\Http;

use common\models\c2mdemr\Http\Response;
use Unirest\Request as UnirestRequest;

/**
 * Our c2mdemr request wrapper; this layers on top
 * of the Unirest Request logic & passes in anything that
 * we specifically need for c2mdemr requests.
 */
class Request
{
    /**
     * The application username we pass into post data
     *
     * @var string
     */
    private static $UserName;

    /**
     * The application password we pass into post data
     *
     * @var string
     */
    private static $Password;   
    /**
     * The primary pattern we're using for the api url.
     *
     * @var string
     */
    protected $path_pattern = "https://connect2mdemr.careclix.com/c2mdapi/api/%s";

    /**
     * The path we're making a request to.
     *
     * @var string
     */
    protected $path;

    /**
     * The headers we'll be sending in the requests.
     *
     * @var array
     */
    protected $headers;

    /**
     * The body we'll be sending in the request.
     *
     * @var array
     */
    protected $body;

    /**
     * Provide this as the "$headers" parameter
     * in the constructor when you don't want to
     * set any headers in the request.
     */
    const NO_HEADERS = [];

    /**
     * Pass this in when you want to use default headers
     * in an c2mdemr request.
     */
    const DEFAULT_HEADERS = [
        "Content-Type" => "application/json;charset=utf-8",
    ];

    /**
     * Create a new request with the path relative to the c2mdemr
     * API url, optionally some headers and some body.
     *
     * @param string $path
     * @param array  $headers
     * @param array  $body
     */
    public function __construct($path = "/", $headers = self::DEFAULT_HEADERS, $body = [])
    {
        $this->path = $this->buildPath($path);

        $this->headers = array_merge([], $headers);

        $this->body = $body;

    }

    /**
     * Set the application credential.
     *
     * @param string $UserName
     * @param string $Password
     */
    public static function setCredential($UserName, $Password)
    {
        self::$UserName = $UserName;
        self::$Password = $Password;
    }


    /**
     * Encode the body as json & encode the data so that it's
     * suitable to be sent up to the API.
     *
     * @param  object|array $what
     * @return string
     */
    public static function json($what)
    {
        
        $post = array_merge(['UserName'=>self::$UserName, 'Password'=>self::$Password], $what);
        return json_encode($post);
    }

    /**
     * Make a post request given the information that we have.
     *
     * @return c2mdemr\Http\Response
     */
    public function post()
    {
        $unirestResponse = UnirestRequest::post($this->path, $this->headers, $this->body);

        return new Response($unirestResponse, $this->path);
    }

    /**
     * Make a get request given the information that we have.
     *
     * @return c2mdemr\Http\Response
     */
    public function get()
    {
        $unirestResponse = UnirestRequest::get($this->path, $this->headers, $this->body);

        return new Response($unirestResponse, $this->path);
    }

    /**
     * Make a put request given the information that we have.
     *
     * @return c2mdemr\Http\Response
     */
    public function put()
    {
        $unirestResponse = UnirestRequest::put($this->path, $this->headers, $this->body);

        return new Response($unirestResponse, $this->path);
    }

    /**
     * Get the url we're going to be requesting.
     *
     * @return string
     */
    public function getUrl()
    {
        return $this->path;
    }


    private function buildPath($path)
    {
        return sprintf($this->path_pattern, trim($path, '/'));
    }
}
