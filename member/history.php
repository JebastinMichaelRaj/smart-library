<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/history.php';
$user = require_role('member');

render_header('History & Fines', 'member/history.php');
echo '<p>Outstanding balance: <strong>' . e(money(member_outstanding((int) $user['member_id']))) . '</strong></p>';
render_history((int) $user['member_id']);
render_footer();
