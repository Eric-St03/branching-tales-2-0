<?php
require_once 'front-controller.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Story Viewer</title>
	<?php 
	
		include "include/inc-head.php";
		
	?>

</head>
<body>

	<header>
		<div class="logo">
			<img src="media/favicon.svg" alt="Logo Branching Tales">
			<h1>Branching Tales</h1>
		</div>
	</header>
    
    <main>

        <dialog class="modal" id="modal-medium"></dialog>

        <dialog class="modal" id="modal-small" closedby="any"></dialog>

        <section class="section-header">
            <h2>Stories</h2>
            <button data-action="showImportModal">Import <img src="media/upload.svg" alt="Import Story"></button>
            <button data-action="newStory">New <img src="media/plus.svg" alt="Create new Story"></button>
        </section>

        <section class="story-list">

        </section>
    </main>

    <?php include "include/inc-footer.php"; ?>

    <script type="module" src="script/stories.js"></script>
</body>
</html>