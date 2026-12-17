<?php

const NIVEIS = [
    '1' => ['nome' => 'Fácil',    'linhas' => 9,  'colunas' => 9,  'minas' => 10],
    '2' => ['nome' => 'Médio',    'linhas' => 16, 'colunas' => 16, 'minas' => 40],
    '3' => ['nome' => 'Difícil',  'linhas' => 16, 'colunas' => 30, 'minas' => 99],
    '4' => ['nome' => 'Clássico', 'linhas' => 10, 'colunas' => 10, 'minas' => 15],
];

function criarJogo($linhas, $colunas, $minas)
{
    $jogo = [
        'linhas'    => $linhas,
        'colunas'   => $colunas,
        'minas'     => $minas,
        'mina'      => [],
        'num'       => [],
        'estado'    => [],
        'abertas'   => 0,
        'bandeiras' => 0,
        'status'    => 'jogando', 
    ];

    for ($l = 0; $l < $linhas; $l++) {
        for ($c = 0; $c < $colunas; $c++) {
            $jogo['mina'][$l][$c] = false;
            $jogo['num'][$l][$c] = 0;
            $jogo['estado'][$l][$c] = 0;
        }
    }

    $colocadas = 0;
    while ($colocadas < $minas) {
        $l = random_int(0, $linhas - 1);
        $c = random_int(0, $colunas - 1);
        if (!$jogo['mina'][$l][$c]) {
            $jogo['mina'][$l][$c] = true;
            $colocadas++;
        }
    }

    for ($l = 0; $l < $linhas; $l++) {
        for ($c = 0; $c < $colunas; $c++) {
            foreach (vizinhos($jogo, $l, $c) as $v) {
                if ($jogo['mina'][$v[0]][$v[1]]) {
                    $jogo['num'][$l][$c]++;
                }
            }
        }
    }

    return $jogo;
}

function vizinhos($jogo, $l, $c)
{
    $lista = [];
    for ($i = -1; $i <= 1; $i++) {
        for ($j = -1; $j <= 1; $j++) {
            $nl = $l + $i;
            $nc = $c + $j;
            if (($i != 0 || $j != 0) && $nl >= 0 && $nl < $jogo['linhas'] && $nc >= 0 && $nc < $jogo['colunas']) {
                $lista[] = [$nl, $nc];
            }
        }
    }
    return $lista;
}


function abrirEmCascata(&$jogo, $l, $c)
{
    if ($jogo['estado'][$l][$c] != 0) {
        return;
    }
    $jogo['estado'][$l][$c] = 1;
    $jogo['abertas']++;

    if ($jogo['num'][$l][$c] == 0) {
        foreach (vizinhos($jogo, $l, $c) as $v) {
            abrirEmCascata($jogo, $v[0], $v[1]);
        }
    }
}

function revelarCelula(&$jogo, $l, $c)
{
    if ($jogo['status'] != 'jogando' || $jogo['estado'][$l][$c] != 0) {
        return;
    }
    if ($jogo['mina'][$l][$c]) {
        $jogo['estado'][$l][$c] = 1;
        $jogo['status'] = 'perdeu';
        return;
    }
    abrirEmCascata($jogo, $l, $c);
    if ($jogo['abertas'] == $jogo['linhas'] * $jogo['colunas'] - $jogo['minas']) {
        $jogo['status'] = 'venceu';
    }
}

function alternarBandeira(&$jogo, $l, $c)
{
    if ($jogo['status'] != 'jogando' || $jogo['estado'][$l][$c] == 1) {
        return;
    }
    if ($jogo['estado'][$l][$c] == 2) {
        $jogo['estado'][$l][$c] = 0;
        $jogo['bandeiras']--;
    } else {
        $jogo['estado'][$l][$c] = 2;
        $jogo['bandeiras']++;
    }
}