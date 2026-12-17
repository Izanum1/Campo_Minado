<?php
session_start();
include 'game.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'novo') {
        $nivel = $_POST['nivel'] ?? '1';
        if (isset(NIVEIS[$nivel])) {
            $n = NIVEIS[$nivel];
            $_SESSION['nivel'] = $nivel;
            $_SESSION['jogo'] = criarJogo($n['linhas'], $n['colunas'], $n['minas']);
        }
    } elseif (isset($_SESSION['jogo'], $_POST['celula'])) {
        $partes = explode('-', $_POST['celula']);
        if (count($partes) === 2 && ctype_digit($partes[0]) && ctype_digit($partes[1])) {
            $l = (int) $partes[0];
            $c = (int) $partes[1];
            $jogo = &$_SESSION['jogo'];
            if ($l < $jogo['linhas'] && $c < $jogo['colunas']) {
                if ($acao === 'revelar') {
                    revelarCelula($jogo, $l, $c);
                } elseif ($acao === 'bandeira') {
                    alternarBandeira($jogo, $l, $c);
                }
            }
        }
    }

    header('Location: index.php');
    exit;
}


if (!isset($_SESSION['jogo'])) {
    $n = NIVEIS['1'];
    $_SESSION['nivel'] = '1';
    $_SESSION['jogo'] = criarJogo($n['linhas'], $n['colunas'], $n['minas']);
}

$jogo = $_SESSION['jogo'];
$nivelAtual = $_SESSION['nivel'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campo Minado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Campo Minado</h1>

        <form method="post" class="barra">
            <input type="hidden" name="acao" value="novo">
            <select name="nivel" aria-label="Nível">
                <?php foreach (NIVEIS as $id => $n): ?>
                    <option value="<?= $id ?>" <?= $id == $nivelAtual ? 'selected' : '' ?>>
                        <?= $n['nome'] ?> (<?= $n['linhas'] ?>x<?= $n['colunas'] ?>, <?= $n['minas'] ?> minas)
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Novo jogo</button>
        </form>

        <?php include 'tabu.php'; ?>
    </main>

    <script src="script.js"></script>
</body>
</html>
