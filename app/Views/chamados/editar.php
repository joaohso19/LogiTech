<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></h1>

        <?php foreach ($erros as $erro): ?>
            <p role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <form action="?url=chamado/atualizar" method="post">
            <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

            <label for="titulo">Título</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                value="<?= htmlspecialchars($chamado['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" required><?= htmlspecialchars($chamado['descricao'], ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="prioridade">Prioridade</label>
            <select id="prioridade" name="prioridade" required>
                <?php foreach (['Alta', 'Media', 'Baixa'] as $prioridade): ?>
                    <option
                        value="<?= htmlspecialchars($prioridade, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $chamado['prioridade'] === $prioridade ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($prioridade, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $status): ?>
                    <option
                        value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $chamado['status'] === $status ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Salvar alterações</button>
            <a href="?url=chamado/index">Cancelar</a>
        </form>
    </main>
</body>
</html>
