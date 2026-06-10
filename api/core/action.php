<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../front-controller.php';


require_once APP_ROOT . "/functions/story/getStoryData.php";
require_once APP_ROOT . "/functions/branch/createBranch.php";
require_once APP_ROOT . "/functions/branch/deleteBranch.php";
require_once APP_ROOT . "/functions/tile/addTile.php";
require_once APP_ROOT . "/functions/tile/deleteTile.php";
require_once APP_ROOT . "/functions/tile/moveTile.php";
require_once APP_ROOT . "/functions/object/addObject.php";
require_once APP_ROOT . "/functions/object/deleteObject.php";
require_once APP_ROOT . "/functions/object/updateObject.php";
require_once APP_ROOT . "/functions/branch/saveBranchSettings.php";
require_once APP_ROOT . "/functions/story/saveStorySettings.php";
require_once APP_ROOT . "/functions/story/createStory.php";
require_once APP_ROOT . "/functions/story/importStory.php";
require_once APP_ROOT . "/functions/story/deleteStory.php";


$isJson = str_contains($_SERVER["CONTENT_TYPE"] ?? "", "application/json");

if ($isJson) {

	// decode JSON body from ajax request
	$action = json_decode(file_get_contents("php://input"), true);

} else {

	$action = [
		"type" => $_POST["type"] ?? null,
		"payload" => $_POST
	];
}


// trigger action
switch ($action["type"]) {

	case "CREATE_STORY":

		$result = createStory(
			$action["payload"]["storyName"]
		);
	
		echo json_encode($result);
		break;
	
	case "IMPORT_STORY":

		$result = importStory(
			$_POST,
			$_FILES
		);
	
		echo json_encode($result);
		break;
	
	case "DELETE_STORY":

		$result = deleteStory(
			$action["payload"]["storyId"]
		);
	
		echo json_encode($result);
		break;

	case "CREATE_BRANCH":

		$result = createBranch(
			$action["payload"]["storyId"],
			$action["payload"]["branchName"]
		);
	
		echo json_encode($result);
		break;
	
	case "DELETE_BRANCH":

		$result = deleteBranch(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"]
		);
	
		echo json_encode($result);
		break;

	case "ADD_TILE":

		$result = addTile(
	
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["position"],
			$action["payload"]["tileType"],
	
			$action["payload"],
			$_FILES
		);
	
		echo json_encode($result);
	
		break;

	case "MOVE_TILE":

		$result = moveTile(
	
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["direction"]
		);
	
		echo json_encode($result);
	
		break;

	case "DELETE_TILE":

		$result = deleteTile(
	
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"]
		);
	
		echo json_encode($result);
	
		break;

	case "SAVE_STORY_NAME":

		$result = saveStoryName(
			$action["payload"]["storyId"],
			$action["payload"]["storyName"]
		);
	
		echo json_encode($result);
		break;

	case "SAVE_BRANCH_NAME":

		$result = saveBranchName(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["branchName"]
		);
	
		echo json_encode($result);
		break;
	
	case "SAVE_BRANCH_BACKGROUND":

		$result = saveBranchBackground(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["branchBackground"]
		);
	
		echo json_encode($result);
		break;
	
	case "SAVE_BRANCH_TILE_SIZE":

		$result = saveBranchTileSize(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["branchTileSize"]
		);
	
		echo json_encode($result);
		break;

	case "SAVE_BRANCH_ORIENTATION":

		$result = saveBranchOrientation(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["branchOrientation"]
		);
	
		echo json_encode($result);
		break;
	
	case "SAVE_BRANCH_FULLSCREEN":

		$result = saveBranchFullscreen(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["branchFullscreen"]
		);
	
		echo json_encode($result);
		break;
	
	case "ADD_ELEMENT":

		$result = addElement(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["elementType"],
			$action["payload"]["left"],
			$action["payload"]["top"],
			$action["payload"]["width"],
			$action["payload"]["height"],
	
			$action["payload"],
			$_FILES
		);
	
		echo json_encode($result);
	
		break;

		
	case "DELETE_OBJECT":

		$result = deleteObject(
	
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["type"],
			$action["payload"]["elementId"],
		);
	
		echo json_encode($result);
	
		break;
	
	case "UPDATE_ELEMENT":

		$result = updateElement(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["elementId"],
			$action["payload"]["elementType"],
	
			$action["payload"],
			$_FILES
		);
	
		echo json_encode($result);
	
		break;

	case "CHANGE_OBJECT_ORDER":

		$result = changeObjectOrder(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["objectId"],
			$action["payload"]["position"]
		);
	
		echo json_encode($result);
		break;

	case "UPDATE_OBJECT_POSITION":

		$result = updateObjectPosition(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["type"],
			$action["payload"]["elementId"],
			$action["payload"]["left"],
			$action["payload"]["top"]
		);
	
		echo json_encode($result);
		break;
	
	case "UPDATE_OBJECT_SIZE":

		$result = updateObjectSize(
			$action["payload"]["storyId"],
			$action["payload"]["branchId"],
			$action["payload"]["tileId"],
			$action["payload"]["type"],
			$action["payload"]["elementId"],
			$action["payload"]["width"],
			$action["payload"]["height"]
		);
	
		echo json_encode($result);
		break;
}