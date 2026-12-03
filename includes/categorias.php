<?php

function garantirCategoriasPadrao($pdo)
{
    $categorias = [
        ['Placas-mãe', 'Placas-mãe para montar e atualizar seu computador.'],
        ['Processadores', 'CPUs para jogos, trabalho e produtividade.'],
        ['Fontes', 'Fontes de alimentação para seu setup.'],
        ['Gabinetes', 'Gabinetes para montagem e organização do computador.']
    ];

    $verificar = $pdo->prepare('SELECT id FROM categoria WHERE LOWER(nome) = LOWER(?) LIMIT 1');
    $inserir = $pdo->prepare('INSERT INTO categoria (nome, descricao) VALUES (?, ?)');

    foreach ($categorias as [$nome, $descricao]) {
        $verificar->execute([$nome]);
        if (!$verificar->fetchColumn()) {
            $inserir->execute([$nome, $descricao]);
        }
    }
}

function imagemCategoriaTechStore($nome)
{
    $nome = mb_strtolower(trim((string) $nome), 'UTF-8');

    $mapa = [
        'placas de vídeo' => 'placas-video.png',
        'placa de vídeo' => 'placas-video.png',
        'memórias ram' => 'memorias.png',
        'memoria ram' => 'memorias.png',
        'memórias' => 'memorias.png',
        'armazenamento' => 'armazenamento.png',
        'periféricos' => 'teclados.png',
        'perifericos' => 'teclados.png',
        'placas-mãe' => 'placas-mae.png',
        'placas mãe' => 'placas-mae.png',
        'processadores' => 'processadores.png',
        'fontes' => 'fontes.png',
        'gabinetes' => 'gabinetes.png',
        'teclados' => 'teclados.png',
        'mouses' => 'mouses.png',
        'headsets' => 'headsets.png',
        'monitores' => 'monitores.png'
    ];

    foreach ($mapa as $termo => $arquivo) {
        if (str_contains($nome, $termo)) {
            return 'assets/img/produtos/' . $arquivo;
        }
    }

    return 'assets/img/produtos/armazenamento.png';
}
