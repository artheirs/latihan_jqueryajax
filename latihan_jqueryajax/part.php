<?php
$keyword = $_POST['keyword'] ?? '';

echo "<p>Teks ini berasal dari file part.php.</p>";
echo "<p>Keyword yang dikirim dari file index.php : " . htmlspecialchars($keyword) . "</p>";
?>
