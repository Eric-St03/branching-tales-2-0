<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comics - Upload</title>
    <?php include "include/inc-head.php"; ?>
</head>
<body>
    
    <form id="importForm" action="functions/fun-import-comic.php" method="post" enctype="multipart/form-data">

    <h3>Import Comic</h3>

        <!-- Drag-and-Drop-Bereich -->
        <label for="comicUploadField" id="imageUpload" class="upload-field">
            <span>Drag and drop or click to add a comic</span>
            <input class="hidden-input" id="comicUploadField" type="file" name="zipFile" multiple accept=".zip">
        </label>

        <div class="button-container">
            <a class="button secondary-bt" href="list.php">Go back</a>
            <button class="button secondary-bt" type="reset">Reset</button>
            <button class="button" type="submit">Import Comic</button>
        </div>
    </form>

    <?php include "include/inc-footer.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const comicForm = document.getElementById("comicForm");
            const uploadArea = document.getElementById("imageUpload");
            const fileInput = document.getElementById("comicUploadField"); // Das Datei-Eingabefeld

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

                importForm.submit();
            });

            // Überwachen Sie das Klicken auf die "Reset"-Schaltfläche
            const resetButton = document.querySelector('button[type="reset"]');
            resetButton.addEventListener("click", function() {
                updateFileNumber(0); // Zurücksetzen der Anzahl der ausgewählten Dateien auf 0
            });
        });
    </script>
</body>
</html>