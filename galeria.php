<?php
require_once 'oficina_db.php';
require_once 'up.php';

// Ativar display de erros para debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Buscar todos os registros com foto
try {
    $sql = "SELECT * FROM sobre WHERE foto_path IS NOT NULL AND foto_path != '' ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $registros = $stmt->fetchAll();
} catch(Exception $e) {
    $registros = [];
    $erro = "Erro ao carregar galeria: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria - Oficina Mecânica</title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            background: #f4f4f4; 
            padding: 20px;
        }
        nav { 
            background: #333; 
            padding: 1rem; 
            margin-bottom: 20px; 
            border-radius: 5px;
        }
        nav a { 
            color: white; 
            text-decoration: none; 
            margin-right: 20px; 
            font-weight: bold;
        }
        nav a:hover { 
            text-decoration: underline; 
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .gallery { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
            margin-top: 20px;
        }
        .card { 
            background: white; 
            border-radius: 8px; 
            overflow: hidden; 
            border: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .card img { 
            width: 100%; 
            height: 250px; 
            object-fit: cover; 
            display: block;
        }
        .card-body { 
            padding: 15px; 
        }
        .card-title { 
            font-size: 1.2em; 
            margin-bottom: 10px; 
            color: #333;
        }
        .card-text { 
            color: #666; 
            margin-bottom: 10px; 
            line-height: 1.4;
        }
        .card-date {
            color: #888;
            font-size: 0.9em;
        }
        .empty { 
            text-align: center; 
            padding: 60px 20px; 
            background: white; 
            border-radius: 8px;
            border: 2px dashed #ddd;
        }
        .empty h2 {
            color: #666;
            margin-bottom: 15px;
        }
        .empty a {
            color: #007bff;
            text-decoration: none;
        }
        .empty a:hover {
            text-decoration: underline;
        }
        .erro {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="sobre.php">Sobre a Oficina</a>
        <a href="galeria.php">Galeria</a>
        <a href="contato.php">Contato</a>
    </nav>

    <div class="container">
        <h1>Galeria de Fotos da Oficina</h1>
        
        <?php if (isset($erro)): ?>
            <div class="erro">
                <?php echo e($erro); ?>
            </div>
        <?php endif; ?>
        
        <?php if (count($registros) > 0): ?>
            <div class="gallery">
                <?php foreach ($registros as $reg): ?>
                    <div class="card">
                        <img src="<?php echo e($reg['foto_path']); ?>" 
                             alt="<?php echo e($reg['titulo']); ?>"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkltYWdlbSBuw6NvIGNhcnJlZ2FkYTwvdGV4dD48L3N2Zz4='">
                        <div class="card-body">
                            <h3 class="card-title"><?php echo e($reg['titulo']); ?></h3>
                            <p class="card-text"><?php echo e(substr($reg['descricao'], 0, 100)); ?><?php echo strlen($reg['descricao']) > 100 ? '...' : ''; ?></p>
                            <div class="card-date">
                                <?php echo date('d/m/Y \à\s H:i', strtotime($reg['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <h2>📷 Nenhuma foto cadastrada</h2>
                <p>Não há imagens na galeria no momento.</p>
                <p>Vá para a página <a href="sobre.php">Sobre a Oficina</a> para adicionar fotos.</p>
            </div>
        <?php endif; ?>
        
        <?php if (count($registros) > 0): ?>
            <div style="text-align: center; margin-top: 30px; color: #666;">
                <p>Total de <?php echo count($registros); ?> foto(s) na galeria</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Efeito de loading para imagens
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '1';
                });
                img.style.opacity = '0';
                img.style.transition = 'opacity 0.3s ease';
                
                // Forçar load para imagens em cache
                if (img.complete) {
                    img.style.opacity = '1';
                }
            });
        });
    </script>
</body>
</html>