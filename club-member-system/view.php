<?php
require_once 'config.php';

$id = valid_id($_GET['id'] ?? null);
$record = $id !== null ? find_member($pdo, $id) : null;

if ($record === null) {
    render_not_found($pdo);
}

render_header($pdo);
?>
<section class="panel-card">
    <div class="panel-header">
        <h2 class="panel-title">Member Record Details</h2>
        <span class="id-pill">ID #<?= h($record['id']) ?></span>
    </div>
    <div class="detail-grid">
        <div class="detail-item"><span class="detail-key">Record ID</span><span class="detail-val"><?= '#' . h($record['id']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Member Number</span><span class="detail-val"><?= h($record['member_number']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Full Name</span><span class="detail-val"><strong><?= h($record['full_name']) ?></strong></span></div>
        <div class="detail-item"><span class="detail-key">Email Address</span><span class="detail-val"><?= h($record['email']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Interest Group</span><span class="detail-val"><?= h($record['interest_group']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Membership Level</span><span class="detail-val"><span class="qty-badge"><?= h($record['membership_level']) ?></span></span></div>
    </div>
    <div class="form-footer">
        <a class="btn btn-primary" href="edit.php?id=<?= h($record['id']) ?>">Edit</a>
        <a class="btn btn-danger-glow" href="delete.php?id=<?= h($record['id']) ?>">Delete</a>
        <a class="btn" href="index.php">Back</a>
    </div>
</section>
<?php render_footer(); ?>
