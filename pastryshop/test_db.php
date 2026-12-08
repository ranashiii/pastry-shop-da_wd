<?php
require __DIR__ . '/db.php';
echo "Connected! Orders: " . $pdo->query("SELECT COUNT(*) FROM tblorders")->fetchColumn();