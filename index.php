<?php
$host = 'db';
$usuario = 'root';
$senha = 'root';
$banco = 'helpdesk';

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");

$conexao->query("
    CREATE TABLE IF NOT EXISTS chamados (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        titulo VARCHAR(150) NOT NULL,
        descricao TEXT NOT NULL,
        status VARCHAR(30) DEFAULT 'Aberto',
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($nome !== '' && $titulo !== '' && $descricao !== '') {
        $stmt = $conexao->prepare(
            "INSERT INTO chamados (nome, titulo, descricao) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nome, $titulo, $descricao);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?sucesso=1");
        exit;
    } else {
        $erro = "Preencha todos os campos.";
    }
}

$resultado = $conexao->query("SELECT * FROM chamados ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk TI</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f4f9;
            color: #263445;
        }
        header {
            background: #253b69;
            color: white;
            padding: 25px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px #00000010;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font: inherit;
        }
        button {
            background: #3159a3;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }
        button:hover { background: #244780; }
        .chamado {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        .status { color: #16834a; font-weight: bold; }
        .sucesso { color: #16834a; font-weight: bold; }
        .erro { color: #b42318; font-weight: bold; }
        small { color: #64748b; }
    </style>
</head>
<body>
<header>
    <h1>HelpDesk TI</h1>
    <p>Sistema de Controle de Chamados de Suporte Técnico</p>
</header>

<main class="container">
    <section class="card">
        <h2>Registrar novo chamado</h2>

        <?php if (isset($_GET['sucesso'])): ?>
            <p class="sucesso">Chamado cadastrado com sucesso!</p>
        <?php endif; ?>
        <?php if ($erro !== ''): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="nome">Nome do solicitante</label>
            <input id="nome" type="text" name="nome" maxlength="100" required>

            <label for="titulo">Título do chamado</label>
            <input id="titulo" type="text" name="titulo" maxlength="150" required>

            <label for="descricao">Descrição do problema</label>
            <textarea id="descricao" name="descricao" rows="4" required></textarea>

            <button type="submit">Enviar chamado</button>
        </form>
    </section>

    <section class="card">
        <h2>Chamados cadastrados</h2>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($chamado = $resultado->fetch_assoc()): ?>
                <article class="chamado">
                    <h3>#<?= (int)$chamado['id'] ?> - <?= htmlspecialchars($chamado['titulo']) ?></h3>
                    <p><strong>Solicitante:</strong> <?= htmlspecialchars($chamado['nome']) ?></p>
                    <p><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($chamado['descricao'])) ?></p>
                    <p class="status">Status: <?= htmlspecialchars($chamado['status']) ?></p>
                    <small>Aberto em: <?= htmlspecialchars($chamado['data_criacao']) ?></small>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhum chamado cadastrado ainda.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
