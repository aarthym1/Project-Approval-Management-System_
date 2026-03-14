<?php
session_start();
include_once '../api/config/database.php';
include_once '../api/classes/Lecturer.php';
if (isset($_FILES['file'])){
    echo json_response(400, 'Profile photo updates are currently disabled.', true);
    die();
}


echo json_response(400, 'You did not provide any image to upload', true);
die();

function json_response($code = 200, $message = null, $error = false, $args = [])
{
    // clear the old headers
    header_remove();
    // set the actual code
    http_response_code($code);
    // set the header to make sure cache is forced
    header('Cache-Control: no-transform,public,max-age=300,s-maxage=900');
    // treat this as json
    header('Content-Type: application/json');
    $status = array(
        200 => '200 OK',
        400 => '400 Bad Request',
        404 => '404 Not Found',
        422 => 'Unprocessable Entity',
        500 => '500 Internal Server Error'
    );
    // ok, validation error, or failure
    header('Status: '.$status[$code]);
    // return the encoded json
    if ($error){
        return json_encode(array(
            'status' => $status[$code] === 200,
            'error' => array('errorCode'=>0,'message' => $message)
        ));
    }
    $payload = array('success' => array('message' => $message));
    if (count($args) != 0){
        $payload['payload'] = $args;
    }
    return json_encode($payload);
}
