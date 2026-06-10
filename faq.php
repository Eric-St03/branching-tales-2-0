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
    
    <main>

        <section class="section-header">
            <h1>FAQ</h1>
            <i><a href="stories.php"><- Home</a></i>
        </section>

        <article>
            <h2>Wie erstelle ich einen neuen Story?</h2>
            <ol>
                <li>Gehe zu der <a href="stories.php">Story-Liste</a></li>
                <li>Klicke aufs Plus</li>
                <li>Gib dem neuen Story einen Namen</li>
                <li>Lade die Story-Panels hoch (Bild-Dateien, JSON-Animationen)</li>
            </ol>
            <i>Tipp: Benenne die Bilder in alphanummerischer Reihenfolge, fürs einfachere anordnen.</i>
        </article>
        <article>
            <h2>Wie füge ich neue Bilder in einem Story hinzu?</h2>
            <ol>
                <li>Gehe zu der <a href="stories.php">Story-Liste</a></li>
                <li>Öffne den Edit-Bereich des gewünschten Stories</li>
                <li>Klicke auf die Upload-Fläche am unteren Ende der Seite</li>
                <li>Lade die Story-Panels hoch (Bild-Dateien, JSON-Animationen)</li>
            </ol>
        </article><article>
            <h2>Wie lösche ich Bilder in einem Story?</h2>
            <ol>
                <li>Gehe zu der <a href="stories.php">Story-Liste</a></li>
                <li>Öffne den Edit-Bereich des gewünschten Stories</li>
                <li>Klicke auf die Upload-Fläche am unteren Ende der Seite</li>
                <li>Lade die Story-Panels hoch (Bild-Dateien, JSON-Animationen)</li>
            </ol>
        </article>
        <article>
            <h2>Wie ändere ich die Reihenfolge der Bilder?</h2>
            <ol>
                <li>Öffne den Edit-Bereich des gewünschten Stories</li>
                <li>Ziehe die Story-Panels per Drag n Drop an die gewünschten Stellen</li>
            </ol>
        </article>
        <article>
            <h2>Wie füge ich Links in Stories ein?</h2>
            <ol>
                <li>Klicke aufs Zahnrad</li>
                <li>Erstelle einen neuen Link durch klicken aufs Plus</li>
                <li>Link eingeben und bestätigen</li>
                <li>Auf die farbige Link-Box klicken</li>
                <li>Passe die Grösse und Position der Link-Box via den Slidern an</li>
            </ol>
        </article>
        <article>
            <h2>Wie lösche ich einen bestehenden Story?</h2>
            <ol>
                <li>Gehe zu der <a href="stories.php">Story-Liste</a></li>
                <li>Klicke auf den Papierkorb neben dem gewünschten Story</li>
                <li>Bestätige die Meldung</li>
            </ol>
        </article>
        <article>
            <h2>Wie ändere die Settings für den Story?</h2>
            <ol>
                <li>Gehe zu der <a href="stories.php">Story-Liste</a></li>
                <li>Öffne den Edit-Bereich des gewünschten Stories</li>
                <li>Passe die gewünschten Settings an</li>
            </ol>
        </article>

    </main>

    <?php include "include/inc-footer.php"; ?>

</body>
</html>