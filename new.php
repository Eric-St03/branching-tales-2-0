<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comics - Upload</title>
    <?php include "include/inc-head.php"; ?>
</head>
<body>
    <form id="comicForm" action="functions/fun-create.php" method="post" enctype="multipart/form-data">
        <input type="text" id="comicName" name="comicName" placeholder="name" required><br>

        <!-- Drag-and-Drop-Bereich -->
        <label for="imageUploadField" id="imageUpload" class="upload-field">
            <span>Drag and drop or click to add an image (<span id="fileNummer">0</span>/10)</span>
            <input class="hidden-input" id="imageUploadField" type="file" name="images[]" multiple accept="image/* json">
        </label>

        <div class="button-container">
            <a class="button secondary-bt" href="list.php">Go back</a>
            <button class="button secondary-bt" type="reset">Reset</button>
            <button class="button" type="submit">Upload</button>
        </div>
    </form>

    <?php include "include/inc-footer.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const comicForm = document.getElementById("comicForm");
            const uploadArea = document.getElementById("imageUpload");
            const fileInput = document.getElementById("imageUploadField"); // Das Datei-Eingabefeld

            uploadArea.addEventListener("dragover", function(e) {
                e.preventDefault();
                uploadArea.classList.add("dragover");
            });

            uploadArea.addEventListener("dragleave", function(e) {
                e.preventDefault();
                uploadArea.classList.remove("dragover");
            });

            uploadArea.addEventListener("drop", function(e) {
                e.preventDefault();
                uploadArea.classList.remove("dragover");
                const files = e.dataTransfer.files;
                fileInput.files = files;
                updateFileNumber(files.length); // Aktualisieren der Anzahl der ausgewählten Dateien
            });

            // Überwachen Sie das Ändern des Datei-Eingabefelds
            fileInput.addEventListener("change", function() {
                updateFileNumber(fileInput.files.length); // Aktualisieren der Anzahl der ausgewählten Dateien
            });

            // Funktion zum Aktualisieren der Anzeige der ausgewählten Dateien
            function updateFileNumber(numFiles) {
                const fileNummer = document.getElementById("fileNummer");
                fileNummer.textContent = numFiles;
            }

            // Überwachen Sie das Klicken auf die "Reset"-Schaltfläche
            const resetButton = document.querySelector('button[type="reset"]');
            resetButton.addEventListener("click", function() {
                updateFileNumber(0); // Zurücksetzen der Anzahl der ausgewählten Dateien auf 0
            });
        });
    </script>
</body>
</html>