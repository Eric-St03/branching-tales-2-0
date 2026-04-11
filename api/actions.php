<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../../front-controller.php';

// decode JSON body from ajax request
$action = json_decode(file_get_contents("php://input"), true);

switch ($action["type"]) {



}