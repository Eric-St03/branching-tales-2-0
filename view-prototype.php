<!DOCTYPE html>
<html lang="en">
<head>
    <title>Story Viewer</title>
    <?php 
    
        include "include/inc-head.php";

        if (isset($_GET["story"])) {                

            $storyName = $_GET["story"];
            $jsonFilePath = "data/" . $storyName . "/story_data.json";

            // check if story is embedded
            $embeddedStory = false;
            $embeddedUrlText = "";
            if (isset($_GET["embedded"]) && $_GET["embedded"] == true) {
                $embeddedStory = true;
                $embeddedUrlText = "&embedded=true";
            }

            if (file_exists($jsonFilePath)) {
                $storyData = json_decode(file_get_contents($jsonFilePath), true);
            }
        }
        
    ?>
</head>
<body>

    <main>
       
    </main>

    <?php 
        if (!isset($_GET["embedded"])) {
            include "include/inc-footer.php"; 
        }
    ?>
    <script>
        
        

    </script>
</body>
</html>
