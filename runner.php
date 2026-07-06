<?php
// Simple PHP runner (for demo purposes only)
// WARNING: Executing arbitrary PHP code is dangerous!
// Use only in a safe, local environment.

if (isset($_POST['code'])) {
    $code = $_POST['code'];

    // Save code to a temporary file
    $tmpFile = tempnam(sys_get_temp_dir(), 'acephp');
    file_put_contents($tmpFile, $code);

    // Capture output
    ob_start();
    include $tmpFile;
    $output = ob_get_clean();

    // Delete temp file
    unlink($tmpFile);

    echo nl2br(htmlspecialchars($output));
} else {
    echo "No code received.";
}
?>
