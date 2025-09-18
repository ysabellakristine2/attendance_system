<?php
require_once 'database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = new Database();

// authentication check
if (!isset($_SESSION['username'])) {
    header("Location: loginH.php");
    exit; 
}

// get user details (its in models.php)
function getUserByID(Database $db, $user_id) {
    $rows = $db->customQuery("SELECT * FROM users WHERE id = ?", [$user_id]);
    return $rows[0] ?? null; // return first row or null
}

// get user details (its in models.php)
$getUserByID = getUserByID($db, $_SESSION['user_id']);

// display the message if it is set in the session
if (isset($_SESSION['message'])): ?>
    <div class="alert">
        <p><?php echo htmlspecialchars($_SESSION['message']); ?></p>
    </div>
    <?php unset($_SESSION['message']); ?>

<?php endif;

// if account is suspended while using it
if ($getUserByID && $getUserByID['is_suspended'] == 1) {
    $_SESSION['message'] = "Your account is suspended. Please contact the administrators.";
    session_write_close(); 
    header("Location: login.php");
    exit;
}