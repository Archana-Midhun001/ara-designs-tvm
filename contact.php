<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $plan    = trim($_POST['plan'] ?? 'General');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $phone === '') {
        header('Location: index.php?status=error');
        exit;
    }

    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO inquiries (name, phone, plan, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $plan, $message]);

    @mail('aradesignstvm@gmail.com', "ARA Inquiry: $name ($plan)", "Name: $name\nPhone: $phone\nPlan: $plan\nMessage: $message", "From: noreply@ara-designstvm.com");
    header('Location: index.php?status=success');
    exit;
}
header('Location: index.php');
