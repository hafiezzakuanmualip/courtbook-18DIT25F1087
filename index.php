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
require_once __DIR__ . '/includes/config.php';
$courts = require __DIR__ . '/data/courts.php';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mb-3">CourtBook Court List</h1>
<p class="text-muted">Choose from the available sports courts.</p>
<div class="row g-3">
<?php foreach ($courts as $court): ?>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($court['name'], ENT_QUOTES, 'UTF-8') ?></h5>
                <p class="mb-1">Type: <?= htmlspecialchars($court['type'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="mb-1">Normal rate: RM<?= number_format($court['normalRate'], 2) ?>/hour</p>
                <p class="mb-3">Peak rate: RM<?= number_format($court['peakRate'], 2) ?>/hour</p>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a class="btn btn-primary" href="booking_form.php?court=<?= urlencode($court['id']) ?>">Book now</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary" href="login.php">Login to book</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
