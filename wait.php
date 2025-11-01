<?php
if (!isset($_GET['id'])) {
    die("Missing ID.");
}
$id = intval($_GET['id']);
?>

<!DOCTYPE html>
<html>
<head><title>Waiting for Approval</title></head>
<body>
    <h3>Please check your email after approval. This page will continue automatically once approved.</h3>

    <script>
        setInterval(() => {
            fetch("check.php?id=<?= $id ?>")
            .then(response => response.json())
            .then(data => {
                if (data.approved == 1) {
                    window.location.href = "process.php?id=<?= $id ?>";
                }
            });
        }, 5000); // check every 5 seconds
    </script>
</body>
</html>
