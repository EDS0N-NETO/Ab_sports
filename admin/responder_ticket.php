<?php

session_start();
require_once 'C:/xampp/htdocs/includes/config.php';
require_once 'C:/xampp/htdocs/includes/header.php';

if (!isset($_GET['ticket_id']) || !is_numeric($_GET['ticket_id'])) {
    $_SESSION['error'] = "Ticket não encontrado.";
    header("Location: support.php");
    exit;
}

$ticket_id = intval($_GET['ticket_id']);

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    $_SESSION['error'] = "Ticket não encontrado.";
    header("Location: support.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['response'])) {
    $response = trim($_POST['response']);
    if (!empty($response)) {
        
        $stmt = $pdo->prepare("INSERT INTO ticket_responses (ticket_id, response, admin_id) VALUES (?, ?, ?)");
        $stmt->execute([$ticket_id, $response, $_SESSION['admin_id']]);

        $stmt = $pdo->prepare("UPDATE tickets SET status = 'Respondido' WHERE id = ?");
        $stmt->execute([$ticket_id]);

        $_SESSION['success'] = "Resposta enviada com sucesso.";
        header("Location: responder_ticket.php?ticket_id=$ticket_id");
        exit;
    } else {
        $_SESSION['error'] = "A resposta não pode ser vazia.";
    }
}

$stmt = $pdo->prepare("
    SELECT r.*, a.nome AS admin_nome
    FROM ticket_responses r
    JOIN admins a ON r.admin_id = a.id
    WHERE r.ticket_id = ?
    ORDER BY r.created_at ASC
");
$stmt->execute([$ticket_id]);
$responses = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Responder Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4">Responder Ticket #<?= $ticket['id'] ?></h2>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="mb-4 border rounded p-3 bg-light">
        <h5><?= htmlspecialchars($ticket['subject']) ?></h5>
        <p><strong>De:</strong> <?= htmlspecialchars($ticket['user_name']) ?></p>
        <p><?= nl2br(htmlspecialchars($ticket['message'])) ?></p>
    </div>

    <?php if (!empty($responses)): ?>
        <div class="mb-4">
            <h5>Respostas Anteriores</h5>
            <?php foreach ($responses as $response): ?>
                <div class="border rounded p-3 mb-2">
                    <p><strong><?= htmlspecialchars($response['admin_nome']) ?>:</strong></p>
                    <p><?= nl2br(htmlspecialchars($response['response'])) ?></p>
                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($response['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="response" class="form-label">Sua Resposta</label>
            <textarea id="response" name="response" class="form-control" rows="5" required></textarea>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Enviar Resposta</button>
        </div>
    </form>

    <div class="mt-4">
        <a href="tickets.php" class="btn btn-outline-secondary">Voltar para os Tickets</a>
    </div>
</div>

</body>
</html>
