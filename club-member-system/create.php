<?php
require_once 'config.php';

$values = [
    'member_number' => '',
    'full_name' => '',
    'email' => '',
    'interest_group' => '',
    'membership_level' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validate_member($_POST);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO members (member_number, full_name, email, interest_group, membership_level) VALUES (:member_number, :full_name, :email, :interest_group, :membership_level)');
        $stmt->execute([
            'member_number' => $values['member_number'],
            'full_name' => $values['full_name'],
            'email' => $values['email'],
            'interest_group' => $values['interest_group'],
            'membership_level' => (int)$values['membership_level'],
        ]);

        set_flash('Member record added successfully.');
        redirect('index.php');
    }
}

render_header($pdo);
render_member_form($values, $errors, 'create');
render_footer();
