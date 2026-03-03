<?php if (!isset($ticket)) return; ?>
<div class="card mb-3">
    <div class="card-body">
        <h6 class="mb-1"><i class="fa fa-user-circle"></i> Ticket #<?= $ticket['id'] ?> — <?= htmlspecialchars($ticket['status']) ?></h6>
        <p><strong>Pergunta:</strong> <?= nl2br(htmlspecialchars($ticket['mensagem'])) ?></p>

        <?php if (!empty($ticket['resposta'])): ?>
            <div class="alert alert-success">
                <strong>Resposta:</strong> <?= nl2br(htmlspecialchars($ticket['resposta'])) ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                Ainda sem resposta.
            </div>
        <?php endif; ?>

        <small class="text-muted">Enviado em: <?= date("d/m/Y H:i", strtotime($ticket['created_at'])) ?></small>
    </div>
</div>
