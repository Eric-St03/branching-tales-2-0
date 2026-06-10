<?php 
require_once 'front-controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Story Viewer</title>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/x-icon" href="media/favicon.svg">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js" integrity="sha512-jEnuDt6jfecCjthQAJ+ed0MTVA++5ZKmlUcmDGBv2vUI/REn6FuIdixLNnQT+vKusE2hhTk2is3cFvv5wA+Sgg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script type="module" src="https://cdn.jsdelivr.net/npm/zero-md@3?register"></script>
	
	<?php 
	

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
		window.storyId = "<?= $storyId ?>";
		window.branchId = "<?= $branchId ?>";
	</script>

	<script type="module" src="script/viewer.js"></script>

</body>
</html>
