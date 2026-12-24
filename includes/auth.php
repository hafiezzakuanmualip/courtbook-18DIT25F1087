<?php
/*
Full Name: [HAFIEZ ZAKUAN BIN MUALIP]
Student Reg. Number: 18DIT25F1087
Class: SW4_G1
Track & Group: [SOFTWARE GROUP 1]
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/config.php';

$timeoutSeconds = 600;
$lastActivity = (int)($_SESSION['last_activity'] ?? 0);

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if ($lastActivity > 0 && (time() - $lastActivity) > $timeoutSeconds) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php?status=timeout');
    exit;
}

$_SESSION['last_activity'] = time();
