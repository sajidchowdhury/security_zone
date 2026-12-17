<?php
session_start();

require_once __DIR__ . '/connect_me.php';

// Update member status only when a member ID exists.
$memberId = $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] ?? null;

if ($memberId !== null && $memberId !== '') {
    try {
        $update = db::conn()->prepare("
            UPDATE webpush_member
            SET flag = :flag,
                last_date = :last_date,
                last_time = :last_time
            WHERE member_id = :member_id
        ");

        $update->execute([
            ':flag' => '0',
            ':last_date' => date('Y-m-d'),
            ':last_time' => date('h:i:s a'),
            ':member_id' => $memberId
        ]);
    } catch (Throwable $e) {
        error_log('Logout status update failed: ' . $e->getMessage());
    }
}

// Clear and destroy the session.
$_SESSION = [];
session_destroy();

// Redirect to the login page.
header('Location: /login/logout', true, 302);
exit;
?>
