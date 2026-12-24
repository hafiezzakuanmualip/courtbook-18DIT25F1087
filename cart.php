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
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['remove']) && filter_var($_GET['remove'], FILTER_VALIDATE_INT) !== false) {
    $removeIndex = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$removeIndex])) {
        array_splice($_SESSION['cart'], $removeIndex, 1);
    }
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$totalFee = 0.0;
foreach ($cart as $booking) {
    $totalFee += (float)$booking['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mb-3">Your Booking Cart</h1>
<?php if (!$cart): ?>
    <div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered table-striped bg-white">
    <thead class="table-primary"><tr><th>#</th><th>Court</th><th>Date</th><th>Start</th><th>Hours</th><th>Fee</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($cart as $index => $booking): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars((string)$booking['courtName'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$booking['date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$booking['startTime'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int)$booking['hours'] ?></td>
            <td>RM<?= number_format((float)$booking['fee'], 2) ?></td>
            <td><a class="btn btn-sm btn-danger" href="cart.php?remove=<?= $index ?>" onclick="return confirm('Remove this booking?')">Remove</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="5" class="text-end">Total fee</th><th colspan="2">RM<?= number_format($totalFee, 2) ?></th></tr></tfoot>
</table>
</div>
<?php endif; ?>
<a class="btn btn-primary" href="booking_form.php">Add another booking</a>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
