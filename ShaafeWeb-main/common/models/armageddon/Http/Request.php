<?php

namespace common\models\armageddon\Http;

use common\models\armageddon\Http\Response;
use Unirest\Request as UnirestRequest;

/**
 * Our armageddon request wrapper; this layers on top
 * of the Unirest Request logic & passes in anything that
 * we specifically need for armageddon requests.
 */
class Request
{
     
    /**
     * The primary pattern we're using for the api url.
     *
     * @var string
     */
    protected $path_pattern = "https://mypreventionsystem.com/api/%s";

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
     * in an armageddon request.
     */
    const DEFAULT_HEADERS = [
        "Content-Type" => "multipart/form-data",
    ];

    /**
     * Create a new request with the path relative to the armageddon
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
     * Encode the body as json & encode the data so that it's
     * suitable to be sent up to the API.
     *
     * @param  object|array $what
     * @return string
     */
    public static function json($what)
    {
        return json_encode($post);
    }

    /**
     * Encode the body as query string
     * suitable to be sent up to the API.
     *
     * @param  array $what
     * @return string
     */
    public static function queryString($what)
    {
        return http_build_query($what);
    }

    /**
     * Make a post request given the information that we have.
     *
     * @return armageddon\Http\Response
     */
    public function post()
    {
        $unirestResponse = UnirestRequest::post($this->path, $this->headers, $this->body);

        return new Response($unirestResponse, $this->path);
    }

    /**
     * Make a get request given the information that we have.
     *
     * @return armageddon\Http\Response
     */
    public function get()
    {
        $unirestResponse = UnirestRequest::get($this->path, $this->headers, $this->body);

        return new Response($unirestResponse, $this->path);
    }

    /**
     * Make a put request given the information that we have.
     *
     * @return armageddon\Http\Response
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
