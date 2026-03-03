<?php
require_once '../includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    header('Content-Type: application/json');
    
    try {

        if (!verifyCsrfToken($_POST['csrf_token'])) {
            throw new Exception('Token de segurança inválido');
        }

        $user_id = (int)$_POST['user_id'];
        
        if ($user_id === $_SESSION['user_id']) {
            throw new Exception('Não pode eliminar a sua própria conta');
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        if ($stmt->rowCount() === 0) {
            throw new Exception('Utilizador não encontrado');
        }

        
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Utilizador eliminado com sucesso',
            'deleted_id' => $user_id
        ]);
        exit;
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
        exit;
    }
}


$users = $pdo->query("
    SELECT id, nome, apelido, email, telefone, is_admin, 
           DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as created_at_formatted
    FROM users 
    ORDER BY created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff6a3d;
            --secondary: #004d40;
            --light-bg: #f8f9fa;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--light-bg); padding: 2rem; }
        h2 { color: var(--secondary); margin-bottom: 2rem; }
        .table { background-color: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        th { background-color: var(--primary); color: white; }
        .btn-danger { background-color: var(--primary); border: none; }
        .btn-danger:hover { background-color: #e65427; }
        #toastContainer { position: fixed; top: 20px; right: 20px; z-index: 1000; }
        .toast { min-width: 300px; }
    </style>
</head>
<body>
    <div id="toastContainer"></div>

    <table class="table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Registado em</th>
                <th>Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr id="userRow-<?= $u['id'] ?>">
                <td><?= htmlspecialchars($u['nome'] . ' ' . $u['apelido']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['telefone']) ?></td>
                <td><?= htmlspecialchars($u['created_at_formatted']) ?></td>
                <td><?= $u['is_admin'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' ?></td>
                <td>

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '<?= generateCsrfToken() ?>';
        const confirmModal = new bootstrap.Modal('#confirmModal');
        let currentUserId = null;
        
        
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                currentUserId = this.dataset.userId;
                document.getElementById('userName').textContent = this.dataset.userName;
                confirmModal.show();
            });
        });
        
        
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!currentUserId) return;
            
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    delete_user: '1',
                    user_id: currentUserId,
                    csrf_token: csrfToken
                })
            })
            .then(response => {
                if (!response.ok) throw new Error('Erro na rede');
                return response.json();
            })
            .then(data => {
                showToast(data.success ? 'success' : 'danger', data.message);
                
                if (data.success) {
                    document.getElementById(`userRow-${data.deleted_id}`)?.remove();
                }
            })
            .catch(error => {
                showToast('danger', 'Erro na comunicação com o servidor');
                console.error('Error:', error);
            })
            .finally(() => {
                confirmModal.hide();
                currentUserId = null;
            });
        });
        
        function showToast(type, message) {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast show align-items-center text-white bg-${type} border-0`;
            toast.role = 'alert';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            toastContainer.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 5000);
        }
    });
    </script>
</body>
</html>