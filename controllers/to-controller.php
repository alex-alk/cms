<?php

$function = $_GET['function'] ?? '';

$function();

function check_connection(): bool 
{
    return json_response(['response' => true]);
}

function download_hotels(): bool
{
    
    return json_response(['response' => true]);
}