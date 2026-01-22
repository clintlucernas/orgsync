<?php
require 'vendor/autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=orgsync', 'root', '');

// Update events
$pdo->exec("UPDATE event SET orgs_id = 'ORGS0025' WHERE orgs_id = 'ORG0025'");
echo "Events updated.\n";

// Update finance reports
$pdo->exec("UPDATE event_finance_reports SET orgs_id = 'ORGS0025' WHERE orgs_id = 'ORG0025'");
echo "Finance reports updated.\n";

// Verify
$count = $pdo->query("SELECT COUNT(*) FROM event WHERE orgs_id = 'ORGS0025'")->fetchColumn();
echo "Events with ORGS0025: $count\n";
