<?php

namespace App;

use Symfony\Component\HttpFoundation\Response;

class MyTools
{
    /**
     * Create a clean Json Response
     * @param bool $success
     * @param string $msg
     * @param $content
     * @return Response
     */
    static public function createJsonResponseObject(bool $success, string $msg, $content = null) {
        return new Response(MyTools::createJsonResponse($success, $msg, $content));
    }

    /**
     * Make a clean Json Encode
     * @param bool $success
     * @param string $msg
     * @param $content
     * @return false|string
     */
    static public function createJsonResponse(bool $success, string $msg, $content = null) {
        return json_encode(array(
            'success' => $success,
            'msg' => $msg,
            'content' => $content
        ));
    }
}