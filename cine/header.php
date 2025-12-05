<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="header">
    <div style="max-width:1200px; margin:auto; display:flex; justify-content:space-between; align-items:center;">
        
        <div style="font-size:26px; font-weight:bold; color:#e50914;">
            CineMat
        </div>

        <div>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                
                <span style="margin-right:15px;">
                    Bem-vindo, 
                    <strong>
                        <?= htmlspecialchars($_SESSION['usuario_nome'] ?? "Usuário") ?>
                    </strong>
                </span>

                <a href="logout.php" class="btn" style="background:#444;">Sair</a>
                <a href="deletar_conta.php" class="btn" style="background:#a00000; margin-left:8px;">
                    Deletar Conta
                </a>

            <?php else: ?>

                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn" style="background:#444; margin-left:8px;">Registrar</a>

            <?php endif; ?>
        </div>
    </div>
</div>
