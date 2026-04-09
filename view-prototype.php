<?php 
require_once 'front-controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Story Viewer</title>
	<?php 
	
		include "include/inc-head.php";

		// get and validate story id
		$rawStoryId = isset($_GET['story']) ? trim($_GET['story']) : '';
		if (preg_match('/^[0-9a-f]{8,13}$/i', $rawStoryId)) {
			$storyId = strtolower($rawStoryId);
		} else {
			echo "No story selected.";
		}

		// get and validate branch id
		$rawBranchId = isset($_GET['branch']) ? trim($_GET['branch']) : '';
		if (preg_match('/^[0-9]+$/', $rawBranchId)) {
			$branchId = $rawBranchId;
		} else {
			$branchId = 1;
		}
		
	?>

	<link rel="stylesheet" href="css/viewer.css">

</head>
<body>

	<main id="story-container"></main>

	<?php 
		if (!isset($_GET["embedded"])) {
			include "include/inc-footer.php"; 
		}
	?>

	<script>
		let storyId = "<?= $storyId ?>";
		let branchId = "<?= $branchId ?>";
	</script>

	<script defer src="script/scr-load-branch.js"></script>

	<script defer src="script/scr-lottie-playmode.js"></script>

</body>
</html>
