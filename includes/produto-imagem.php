<?php
function imagemPadraoProduto($produto)
{
    $imagem = trim((string) ($produto['imagem'] ?? ''));

    if ($imagem !== '') {
        return $imagem;
    }

    $categoria = mb_strtolower((string) ($produto['categoria_nome'] ?? ''), 'UTF-8');
    $nome = mb_strtolower((string) ($produto['nome'] ?? ''), 'UTF-8');
    $texto = $categoria . ' ' . $nome;

    $mapa = [
        'placas-video.png' => ['placa de vídeo', 'placa video', 'gpu', 'rtx', 'gtx', 'radeon'],
        'processadores.png' => ['processador', 'cpu', 'ryzen', 'intel core', 'core i'],
        'placas-mae.png' => ['placa-mãe', 'placa mae', 'motherboard'],
        'memorias.png' => ['memória', 'memoria', 'ram', 'ddr'],
        'gabinetes.png' => ['gabinete', 'case'],
        'monitores.png' => ['monitor', 'display'],
        'teclados.png' => ['teclado', 'keyboard'],
        'mouses.png' => ['mouse', 'rato'],
        'headsets.png' => ['headset', 'fone', 'auricular'],
        'armazenamento.png' => ['armazenamento', 'ssd', 'hd', 'nvme'],
        'fontes.png' => ['fonte', 'psu'],
        'mousepads.png' => ['mousepad', 'mouse pad', 'deskpad']
    ];

    foreach ($mapa as $arquivo => $termos) {
        foreach ($termos as $termo) {
            if (str_contains($texto, $termo)) {
                return 'assets/img/produtos/' . $arquivo;
            }
        }
    }

    return 'assets/img/produtos/gabinetes.png';
}
