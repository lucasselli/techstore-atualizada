const listaProdutos = document.getElementById('lista-produtos');
const mensagem = document.getElementById('mensagem');
const categoriaAtual = Number(listaProdutos?.dataset.categoria || 0);
const usuarioAdmin = listaProdutos?.dataset.admin === '1';

async function carregarProdutos() {
    listaProdutos.innerHTML = '<div class="vazio-produtos">Carregando produtos...</div>';

    try {
        const resposta = await fetch('api/catalogo.php');
        const produtos = await resposta.json();

        if (!resposta.ok) {
            throw new Error(produtos.erro || 'Erro ao carregar produtos.');
        }

        const produtosFiltrados = categoriaAtual > 0
            ? produtos.filter(produto => Number(produto.categoria_id) === categoriaAtual)
            : produtos;

        if (!Array.isArray(produtosFiltrados) || produtosFiltrados.length === 0) {
            listaProdutos.innerHTML = '<div class="vazio-produtos">Nenhum produto cadastrado.</div>';
            return;
        }

        listaProdutos.innerHTML = produtosFiltrados.map(produto => {
            const estoque = Number(produto.quantidade);
            const imagem = produto.imagem || imagemPadrao(produto);
            const categoria = produto.categoria_nome || 'Tecnologia';

            return `
                <article class="produto-card">
                    <div class="produto-imagem">
                        <img src="${escaparHTML(imagem)}" alt="${escaparHTML(produto.nome)}"
                             onerror="this.onerror=null;this.src='assets/img/produtos/placas-video.png'">
                    </div>
                    <div class="produto-info">
                        <span class="produto-categoria">${escaparHTML(categoria)}</span>
                        <h2>${escaparHTML(produto.nome)}</h2>
                        <p>${escaparHTML(produto.descricao || 'Produto selecionado para seu setup.')}</p>
                        <div class="produto-preco">${formatarPreco(produto.preco)}</div>
                        <span class="${estoque > 0 ? 'produto-estoque' : 'produto-esgotado'}">
                            ${estoque > 0 ? `${estoque} unidade(s) em estoque` : 'Sem estoque'}
                        </span>
                        <div class="produto-acoes">
                            ${estoque > 0 ? `<button type="button" class="btn btn-adicionar" data-id="${escaparHTML(produto.id)}">Adicionar ao carrinho</button>` : '<button class="btn" disabled>Indisponível</button>'}
                            ${usuarioAdmin ? `<a class="btn btn-secundario" href="produto-editar.php?id=${encodeURIComponent(produto.id)}">Editar</a><button type="button" class="btn-excluir" data-id="${escaparHTML(produto.id)}">Excluir</button>` : ''}
                        </div>
                    </div>
                </article>
            `;
        }).join('');

    } catch (erro) {
        listaProdutos.innerHTML = '<div class="vazio-produtos">Não foi possível carregar os produtos.</div>';
        mensagem.textContent = erro.message;
    }
}

listaProdutos.addEventListener('click', async evento => {
    const botaoAdicionar = evento.target.closest('.btn-adicionar');

    if (botaoAdicionar) {
        const id = Number(botaoAdicionar.dataset.id);
        botaoAdicionar.disabled = true;
        mensagem.textContent = 'Adicionando produto ao carrinho...';

        try {
            const resposta = await fetch('carrinho-adicionar.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id, quantidade: 1})
            });
            const resultado = await resposta.json();

            if (resposta.status === 401) {
                const retorno = window.location.pathname + window.location.search;
                window.location.href = 'login.php?retorno=' + encodeURIComponent(retorno);
                return;
            }
            if (!resposta.ok) throw new Error(resultado.erro || 'Não foi possível adicionar o produto.');
            mensagem.textContent = resultado.mensagem;
        } catch (erro) {
            mensagem.textContent = erro.message;
        } finally {
            botaoAdicionar.disabled = false;
        }
        return;
    }

    const botaoExcluir = evento.target.closest('.btn-excluir');
    if (!botaoExcluir) return;

    const id = Number(botaoExcluir.dataset.id);
    if (!Number.isInteger(id) || id < 1) {
        mensagem.textContent = 'ID do produto inválido.';
        return;
    }

    if (!window.confirm(`Tem certeza que deseja excluir o produto ID ${id}? Essa ação não pode ser desfeita.`)) return;

    botaoExcluir.disabled = true;
    mensagem.textContent = 'Excluindo produto...';

    try {
        const resposta = await fetch('api/produtos-acao.php', {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id})
        });
        const resultado = await resposta.json();

        if (!resposta.ok) throw new Error(resultado.erro || 'Não foi possível excluir o produto.');
        mensagem.textContent = resultado.mensagem || 'Produto excluído com sucesso!';
        await carregarProdutos();
    } catch (erro) {
        mensagem.textContent = erro.message;
        botaoExcluir.disabled = false;
    }
});

function imagemPadrao(produto) {
    const categoria = String(produto.categoria_nome || '').toLocaleLowerCase('pt-BR');
    const nome = String(produto.nome || '').toLocaleLowerCase('pt-BR');
    const texto = `${categoria} ${nome}`;
    const mapa = [
        ['placas-video.png', ['placa de vídeo', 'placa video', 'gpu', 'rtx', 'gtx', 'radeon']],
        ['processadores.png', ['processador', 'cpu', 'ryzen', 'intel core', 'core i']],
        ['placas-mae.png', ['placa-mãe', 'placa mae', 'motherboard']],
        ['memorias.png', ['memória', 'memoria', 'ram', 'ddr']],
        ['gabinetes.png', ['gabinete', 'case']],
        ['monitores.png', ['monitor', 'display']],
        ['teclados.png', ['teclado', 'keyboard']],
        ['mouses.png', ['mouse', 'rato']],
        ['headsets.png', ['headset', 'fone', 'auricular']],
        ['armazenamento.png', ['armazenamento', 'ssd', 'hd', 'nvme']],
        ['fontes.png', ['fonte', 'psu']],
        ['mousepads.png', ['mousepad', 'mouse pad', 'deskpad']]
    ];

    for (const [arquivo, termos] of mapa) {
        if (termos.some(termo => texto.includes(termo))) {
            return `assets/img/produtos/${arquivo}`;
        }
    }

    return 'assets/img/produtos/gabinetes.png';
}

function formatarPreco(preco) {
    return Number(preco).toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
}

function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caractere => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[caractere]);
}

carregarProdutos();
