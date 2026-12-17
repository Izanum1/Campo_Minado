<?php

$fim = $jogo['status'] != 'jogando';
?>
<div class="info">
    <span>Minas restantes: <strong><?= $jogo['minas'] - $jogo['bandeiras'] ?></strong></span>
    <button type="button" id="modo" aria-pressed="false">🚩 Modo bandeira: desligado</button>
</div>

<?php if ($jogo['status'] == 'venceu'): ?>
    <p class="msg ganhou">Parabéns, você venceu!</p>
<?php elseif ($jogo['status'] == 'perdeu'): ?>
    <p class="msg perdeu">BOOM! Você perdeu.</p>
<?php endif; ?>

<form method="post" id="tabuleiro">
    <input type="hidden" name="acao" id="acao" value="revelar">
    <div class="grade" style="--colunas: <?= $jogo['colunas'] ?>">
        <?php for ($l = 0; $l < $jogo['linhas']; $l++): ?>
            <?php for ($c = 0; $c < $jogo['colunas']; $c++): ?>
                <?php
                $estado = $jogo['estado'][$l][$c];
                $classe = 'celula';
                $texto = '';
                $desabilitada = $fim;

                if ($estado == 1) {
                    $desabilitada = true;
                    if ($jogo['mina'][$l][$c]) {
                        $classe .= ' mina explodiu';
                        $texto = '💥';
                    } else {
                        $classe .= ' aberta';
                        $n = $jogo['num'][$l][$c];
                        if ($n > 0) {
                            $classe .= ' n' . $n;
                            $texto = $n;
                        }
                    }
                } elseif ($fim && $jogo['mina'][$l][$c]) {
                    // só mostra as minas quando o jogo acabou
                    $classe .= ' mina';
                    $texto = '💣';
                } elseif ($estado == 2) {
                    $texto = '🚩';
                }
                ?>
                <button type="submit" name="celula" value="<?= $l ?>-<?= $c ?>"
                        class="<?= $classe ?>" <?= $desabilitada ? 'disabled' : '' ?>
                        aria-label="Linha <?= $l + 1 ?>, coluna <?= $c + 1 ?>"><?= $texto ?></button>
            <?php endfor; ?>
        <?php endfor; ?>
    </div>
</form>
<p class="dica">Clique para revelar. Botão direito (ou o modo bandeira, no celular) para marcar.</p>
