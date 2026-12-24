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
$courts = require __DIR__ . '/data/courts.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';
use App\Booking\FeeCalculator;

$preferredCourt = $_COOKIE['preferred_court'] ?? '';
$selectedCourt = (string)($_POST['courtId'] ?? $_GET['court'] ?? $preferredCourt);
$bookingDate = (string)($_POST['bookingDate'] ?? '');
$startTime = (string)($_POST['startTime'] ?? '08:00');
$hours = (string)($_POST['hours'] ?? '1');
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courtId = filter_input(INPUT_POST, 'courtId', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';
    $dateValue = filter_input(INPUT_POST, 'bookingDate', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';
    $timeValue = filter_input(INPUT_POST, 'startTime', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';
    $hoursValue = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT);

    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }
    $dateObject = DateTime::createFromFormat('Y-m-d', $dateValue);
    if (!$dateObject || $dateObject->format('Y-m-d') !== $dateValue) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($dateValue < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }
    if (!preg_match('/^(08|09|1[0-9]|20|21):00$/', $timeValue)) {
        $errors[] = 'Start time must be a full hour from 08:00 to 21:00.';
    }
    if ($hoursValue === false || $hoursValue < 1 || $hoursValue > 4) {
        $errors[] = 'Number of hours must be between 1 and 4.';
    }

    if (!$errors) {
        try {
            $calculator = new FeeCalculator($courts);
            $fee = $calculator->calculateBookingFee($courtId, $timeValue, (int)$hoursValue);
            $_SESSION['cart'] = $_SESSION['cart'] ?? [];
            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'date' => $dateValue,
                'startTime' => $timeValue,
                'hours' => (int)$hoursValue,
                'fee' => $fee,
            ];
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            $success = 'Booking added to your cart. Total fee: RM' . number_format($fee, 2);
            $selectedCourt = $courtId;
        } catch (InvalidArgumentException $exception) {
            $errors[] = 'Unable to process booking. Please check your booking details.';
            error_log(date('[Y-m-d H:i:s] ') . $exception->getMessage() . PHP_EOL, 3, LOG_FILE);
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mb-3">Book a Court</h1>
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0">
    <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<div class="card shadow-sm" style="max-width: 650px;"><div class="card-body">
<form method="post" action="booking_form.php">
    <div class="mb-3">
        <label class="form-label" for="courtId">Court</label>
        <select class="form-select" id="courtId" name="courtId" required>
            <option value="">Select court</option>
            <?php foreach ($courts as $court): ?>
                <option value="<?= htmlspecialchars($court['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $selectedCourt === $court['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($court['name'] . ' - ' . $court['type'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="bookingDate">Date</label>
        <input class="form-control" type="date" id="bookingDate" name="bookingDate"
               min="<?= date('Y-m-d') ?>"
               value="<?= htmlspecialchars($bookingDate, ENT_QUOTES, 'UTF-8') ?>" required>
        <div class="form-text">Use the calendar to select today or any future date.</div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="startTime">Start time</label>
        <input class="form-control" type="time" id="startTime" name="startTime"
               min="08:00" max="21:00" step="3600"
               value="<?= htmlspecialchars($startTime, ENT_QUOTES, 'UTF-8') ?>" required>
        <div class="form-text">Choose a full-hour start time between 08:00 and 21:00.</div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="hours">Number of hours</label>
        <input class="form-control" type="number" id="hours" name="hours"
               min="1" max="4" step="1"
               value="<?= htmlspecialchars((string)$hours, ENT_QUOTES, 'UTF-8') ?>" required>
        <div class="form-text">Enter any whole number from 1 to 4 hours. The booking must finish by 22:00.</div>
    </div>
    <button class="btn btn-primary" type="submit">Add to Cart</button>
    <a class="btn btn-outline-secondary" href="cart.php">View Cart</a>
</form>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
