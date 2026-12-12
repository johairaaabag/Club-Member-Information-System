<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, member_number, full_name, email, interest_group, membership_level FROM members ORDER BY id DESC');
$records = $stmt->fetchAll();

render_header($pdo, 'list');
?>
<section class="panel-card">
    <div class="panel-header"><h2 class="panel-title">Member Records</h2></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Member Number</th><th>Full Name</th><th>Email Address</th><th>Interest Group</th><th>Membership Level</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (!$records): ?>
                <tr><td colspan="7" class="empty-state">No records found</td></tr>
            <?php else: ?>
                <?php foreach ($records as $record): ?>
                <tr>
                    <td><span class="id-pill">#<?= h($record['id']) ?></span></td>
                    <td><?= h($record['member_number']) ?></td>
                    <td><strong><?= h($record['full_name']) ?></strong></td>
                    <td><?= h($record['email']) ?></td>
                    <td><?= h($record['interest_group']) ?></td>
                    <td><span class="qty-badge"><?= h($record['membership_level']) ?></span></td>
                    <td class="actions-cell">
                        <a class="btn btn-sm" href="view.php?id=<?= h($record['id']) ?>">View</a>
                        <a class="btn btn-sm" href="edit.php?id=<?= h($record['id']) ?>">Edit</a>
                        <a class="btn btn-sm btn-danger-glow" href="delete.php?id=<?= h($record['id']) ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer(); ?>
