<?php
require __DIR__ . '/oficina_db.php';
require __DIR__ . '/up.php';

// Ativar display de erros para debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

$mensagem = '';

// CRIAR REGISTRO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'criar') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $foto = upload_foto('foto');

    if ($titulo !== '' && $descricao !== '') {
        try {
            $st = $pdo->prepare("INSERT INTO sobre (titulo, descricao, foto_path) VALUES (:t, :d, :f)");
            $st->execute([':t' => $titulo, ':d' => $descricao, ':f' => $foto]);
            $mensagem = "Registro criado com sucesso!";
        } catch (Exception $e) {
            $mensagem = "Erro ao criar: " . $e->getMessage();
        }
    } else {
        $mensagem = "Preencha título e descrição!";
    }
}

// DELETAR REGISTRO
if (($_GET['acao'] ?? '') === 'del' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Buscar foto para deletar do servidor
        $st = $pdo->prepare("SELECT foto_path FROM sobre WHERE id=:id");
        $st->execute([':id' => $id]);
        if ($row = $st->fetch()) {
            if ($row['foto_path'] && file_exists($row['foto_path'])) {
                @unlink($row['foto_path']);
            }
        }
        // Deletar registro
        $pdo->prepare("DELETE FROM sobre WHERE id=:id")->execute([':id' => $id]);
        $mensagem = "Registro deletado com sucesso!";
    } catch (Exception $e) {
        $mensagem = "Erro ao deletar: " . $e->getMessage();
    }
}

// BUSCAR REGISTROS
try {
    $lista = $pdo->query("SELECT * FROM sobre ORDER BY id DESC")->fetchAll();
} catch (Exception $e) {
    $lista = [];
    $mensagem = "Erro ao carregar registros: " . $e->getMessage();
}

// EDITAR REGISTRO - CARREGAR DADOS
$edit = null;
if (($_GET['acao'] ?? '') === 'edit' && isset($_GET['id'])) {
    try {
        $st = $pdo->prepare("SELECT * FROM sobre WHERE id=:id");
        $st->execute([':id' => (int)$_GET['id']]);
        $edit = $st->fetch();
    } catch (Exception $e) {
        $mensagem = "Erro ao carregar registro: " . $e->getMessage();
    }
}

// ATUALIZAR REGISTRO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'atualizar') {
    $id = (int)$_POST['id'];
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $fotoNova = upload_foto('foto');

    if ($titulo !== '' && $descricao !== '') {
        try {
            if ($fotoNova) {
                // Deletar foto antiga
                $st = $pdo->prepare("SELECT foto_path FROM sobre WHERE id=:id");
                $st->execute([':id' => $id]);
                if ($row = $st->fetch() && $row['foto_path'] && file_exists($row['foto_path'])) {
                    @unlink($row['foto_path']);
                }
                // Atualizar com nova foto
                $sql = "UPDATE sobre SET titulo=:t, descricao=:d, foto_path=:f WHERE id=:id";
                $args = [':t' => $titulo, ':d' => $descricao, ':f' => $fotoNova, ':id' => $id];
            } else {
                // Atualizar sem alterar foto
                $sql = "UPDATE sobre SET titulo=:t, descricao=:d WHERE id=:id";
                $args = [':t' => $titulo, ':d' => $descricao, ':id' => $id];
            }
            $pdo->prepare($sql)->execute($args);
            $mensagem = "Registro atualizado com sucesso!";
        } catch (Exception $e) {
            $mensagem = "Erro ao atualizar: " . $e->getMessage();
        }
    } else {
        $mensagem = "Preencha título e descrição!";
    }
}
?>

<?php include __DIR__ . '/header.php'; ?>

<h2>Sobre a Oficina (CRUD)</h2>

<?php if ($mensagem): ?>
    <p style="color: green; background: #e8f5e8; padding: 10px;"><?= e($mensagem) ?></p>
<?php endif; ?>

<h3>Criar novo registro</h3>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="acao" value="criar">
    <p>
        <label>Título:</label><br>
        <input type="text" name="titulo" required style="width: 300px;">
    </p>
    <p>
        <label>Descrição:</label><br>
        <textarea name="descricao" rows="5" cols="60" required></textarea>
    </p>
    <p>
        <label>Foto:</label><br>
        <input type="file" name="foto" accept="image/*">
    </p>
    <p><button type="submit">Salvar</button></p>
</form>

<?php if ($edit): ?>
<hr>
<h3>Editar registro #<?= e($edit['id']) ?></h3>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="acao" value="atualizar">
    <input type="hidden" name="id" value="<?= e($edit['id']) ?>">
    <p>
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= e($edit['titulo']) ?>" required style="width: 300px;">
    </p>
    <p>
        <label>Descrição:</label><br>
        <textarea name="descricao" rows="5" cols="60" required><?= e($edit['descricao']) ?></textarea>
    </p>
    <p>
        <label>Foto (enviar nova para substituir):</label><br>
        <input type="file" name="foto" accept="image/*">
    </p>
    <?php if ($edit['foto_path']): ?>
        <p>
            <label>Foto atual:</label><br>
            <img src="<?= e($edit['foto_path']) ?>" width="200">
        </p>
    <?php endif; ?>
    <p><button type="submit">Atualizar</button></p>
</form>
<?php endif; ?>

<hr>
<h3>Registros Cadastrados</h3>
<?php if (!$lista): ?>
    <p>Nenhum registro cadastrado.</p>
<?php else: ?>
<table border="1" cellpadding="8" cellspacing="0" style="width: 100%;">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Descrição</th>
        <th>Foto</th>
        <th>Ações</th>
    </tr>
    <?php foreach ($lista as $r): ?>
    <tr>
        <td><?= e($r['id']) ?></td>
        <td><?= e($r['titulo']) ?></td>
        <td><?= nl2br(e($r['descricao'])) ?></td>
        <td>
            <?php if ($r['foto_path']): ?>
                <img src="<?= e($r['foto_path']) ?>" width="120">
            <?php else: ?>
                <em>Sem foto</em>
            <?php endif; ?>
        </td>
        <td>
            <a href="sobre.php?acao=edit&id=<?= e($r['id']) ?>">Editar</a> |
            <a href="sobre.php?acao=del&id=<?= e($r['id']) ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>