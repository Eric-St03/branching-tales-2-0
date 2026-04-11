<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../../front-controller.php';


require_once  APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/createBranch.php";

// decode JSON body from ajax request
$action = json_decode(file_get_contents("php://input"), true);

switch ($action["type"]) {

	case "CREATE_BRANCH":

		$result = createBranch(
			$action["payload"]["storyId"],
			$action["payload"]["branchName"]
		);
	
		echo json_encode($result);
		break;
}