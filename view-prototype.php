<!DOCTYPE html>
<html lang="en">
<head>
    <title>Story Viewer</title>
    <?php 
    
        include "include/inc-head.php";

        // get and validate story id
        $rawStoryId = isset($_GET['story']) ? trim($_GET['story']) : '';
        if (preg_match('/^[0-9a-f]{13}$/i', $rawStoryId)) {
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
</head>
<body>

    <main>
        <div id="branch-container"></div>
    </main>

    <?php 
        if (!isset($_GET["embedded"])) {
            include "include/inc-footer.php"; 
        }
    ?>

    <script>

        // display branch via ajax request
        let controller = null;

        async function loadBranch(storyId, branchId) {
            if (controller) controller.abort();
            controller = new AbortController();

            const container = document.getElementById('branch-container');
            container.innerHTML = '<div>Loading…</div>';

            try {
                const res = await fetch('functions/fun-assemble-branch.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ storyId: storyId, branchId: branchId }),
                signal: controller.signal
                });
                if (!res.ok) throw new Error('Network error');
                const html = await res.text();
                container.innerHTML = html;
                if (typeof initBranch === 'function') initBranch(container);
            } catch (err) {
                if (err.name !== 'AbortError') container.innerHTML = '<div style="color:red">Load failed</div>';
            }
        }

        // initial load example
        loadBranch(<?= $storyId ?>, <?= $branchId ?>);
    </script>
</body>
</html>
