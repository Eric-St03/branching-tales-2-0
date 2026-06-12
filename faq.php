<?php
require_once 'front-controller.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>FAQ</title>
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
    
    <main class="subpage">

        <section class="section-header">
            <h1>FAQ</h1>
            <i><a href="stories.php"><- Home</a></i>
        </section>

        <article>
            <h2>How do I create a new story?</h2>
            <ol>
                <li>Go to the <a href="stories.php">Story List</a></li>
                <li>Click the plus button</li>
                <li>Give the new story a name</li>
                <li>Add your first tile.</li>
            </ol>
        </article>
        <article>
            <h2>How do I add new tiles to a story?</h2>
            <ol>
                <li>Select the tile tool (Shift+T)</li>
                <li>Click the plus symbol (+) at the location where you want to insert a new tile</li>
                <li>Choose between uploading images/animations, text in Markdown format, or setting a size via aspect ratio.</li>
                <li>Confirm</li>
            </ol>
            <i>Supported: Image files, Lottie animations (.json)</i>
        </article>
        <article>
            <h2>How do I add new images/animations to a story?</h2>
            <ol>
                <li>Select the image tool (i)</li>
                <li>Draw a frame the size of the image/animation</li>
                <li>Upload the image/animation</li>
                <li>You can edit it afterwards</li>
            </ol>
            <i>Supported: Image files, Lottie animations (.json)</i>
        </article>
        <article>
            <h2>How do I add text to a story?</h2>
            <ol>
                <li>Select the text tool (t)</li>
                <li>Draw a frame the size of the text field</li>
                <li>Copy/write the text in Markdown format</li>
                <li>Upload the text</li>
                <li>You can edit it afterwards</li>
            </ol>
            <i>Supported: Image files, Lottie animations (.json)</i>
        </article>
        <article>
            <h2>How do I delete a tile?</h2>
            <ol>
                <li>Select the select tool (v)</li>
                <li>Click on the three dots next to the desired tile</li>
                <li>Click on the trash icon</li>
                <li>Confirm the deletion</li>
            </ol>
        </article>
        <article>
            <h2>How do I delete objects?</h2>
            <ol>
                <li>Select an object with the select tool (v)</li>
                <li>Delete the object via context menu (right-click) or Delete via keyboard</li>
                <li>Confirm the deletion</li>
            </ol>
        </article>
        <article>
            <h2>How do I change the order of tiles?</h2>
            <ol>
                <li>Select the select tool (v)</li>
                <li>Click on the three dots next to the desired tile</li>
                <li>Click on the arrow in the desired direction</li>
            </ol>
        </article>
        <article>
            <h2>How do I change the order of objects?</h2>
            <ol>
                <li>Select an object with the select tool (v)</li>
                <li>Open the context menu with right-click</li>
                <li>Click on the arrow in the desired direction</li>
            </ol>
        </article>
        <article>
            <h2>How do I add links in stories?</h2>
            <ol>
                <li>Select the link tool (l)</li>
                <li>Draw a frame the size of the link</li>
                <li>Select a branch or enter a URL</li>
                <li>Confirm</li>
            </ol>
        </article>
        <article>
            <h2>How do I delete a branch?</h2>
            <ol>
                <li>Click on the settings icon (Ctr+,)</li>
                <li>Delete the branch</li>
                <li>Confirm the deletion</li>
            </ol>
            <i>The last branch cannot be deleted.</i>
        </article>
        <article>
            <h2>How do I delete an existing story?</h2>
            <ol>
                <li>Click on the settings icon (Ctr+,)</li>
                <li>Go to the story settings</li>
                <li>Delete the story</li>
                <li>Confirm the deletion</li>
            </ol>
        </article>
        <article>
            <h2>How do I change the settings for the branch/story?</h2>
            <ol>
                <li>Click on the settings icon (Ctr+,)</li>
                <li>Adjust the desired settings</li>
            </ol>
        </article>

    </main>

    <?php include "include/inc-footer.php"; ?>

</body>
</html>
```