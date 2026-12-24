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

$users = require __DIR__ . '/data/users.php';
$error = '';
$now = time();
$_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
$_SESSION['lock_until'] = $_SESSION['lock_until'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL) ?: '';
    $password = (string)($_POST['password'] ?? '');

    if ((int)$_SESSION['lock_until'] > $now) {
        $remaining = (int)$_SESSION['lock_until'] - $now;
        $error = 'Login is temporarily blocked. Please wait ' . $remaining . ' seconds.';
    } else {
        $user = $users[$email] ?? null;
        if ($user !== null && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['email' => $email, 'name' => $user['name']];
            $_SESSION['last_activity'] = time();
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lock_until'] = 0;
            header('Location: booking_form.php');
            exit;
        }

        $_SESSION['login_attempts'] = (int)$_SESSION['login_attempts'] + 1;
        if ((int)$_SESSION['login_attempts'] >= 3) {
            $_SESSION['lock_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
            $error = 'Too many failed attempts. Please wait 300 seconds.';
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mb-3">Student Login</h1>
<?php if (($_GET['status'] ?? '') === 'timeout'): ?>
    <div class="alert alert-warning">Your session expired due to 10 minutes of inactivity. Please log in again.</div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<div class="card shadow-sm" style="max-width: 520px;">
    <div class="card-body">
        <form method="post" action="login.php">
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
    </div>
</div>
<p class="mt-3 text-muted">Test accounts are listed in README.md.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
