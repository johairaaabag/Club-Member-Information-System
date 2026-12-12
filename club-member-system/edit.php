<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
$record = $id !== null ? find_member($pdo, $id) : null;

if ($record === null) {
    render_not_found($pdo);
}

$values = $record;
$errors = [];

if ($isPost) {
    [$submitted, $errors] = validate_member($_POST);
    $values = array_merge($record, $submitted);

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE members SET member_number = :member_number, full_name = :full_name, email = :email, interest_group = :interest_group, membership_level = :membership_level WHERE id = :id');
        $stmt->execute([
            'member_number' => $values['member_number'],
            'full_name' => $values['full_name'],
            'email' => $values['email'],
            'interest_group' => $values['interest_group'],
            'membership_level' => (int)$values['membership_level'],
            'id' => $id,
        ]);

        set_flash('Member record #' . $id . ' updated successfully.');
        redirect('index.php');
    }
}

render_header($pdo);
render_member_form($values, $errors, 'edit');
render_footer();
