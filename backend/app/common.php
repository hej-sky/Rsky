<?php
function api_response($data = [], $message = 'success', $code = 200) {
    return json([
        'code' => $code,
        'message'  => $message,
        'data' => $data,
        'time' => time(),
    ])->contentType('application/json', 'utf-8');
}