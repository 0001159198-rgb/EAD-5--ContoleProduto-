let produtos = [];

const form = document.getElementById("productForm");
const lista = document.getElementById("productList");
const messageDiv = document.getElementById("message");
const inputPesquisa = document.getElementById("pesquisar");

// Carrega produtos do PHP
async function carregarProdutos() {
    try {
        const res = await fetch("listar.php");
        produtos = await res.json();
        render();
    } catch (err) {
        showMessage("Erro ao carregar produtos!", "error");
        console.error(err);
    }
}

// Submissão do formulário (salvar ou editar)
form.addEventListener("submit", async function(e) {
    e.preventDefault();

    const codigo = document.getElementById("codigo").value;
    const nome = document.getElementById("nome").value.trim();
    const descricao = document.getElementById("descricao").value.trim();
    const preco = parseFloat(document.getElementById("preco").value);
    const quantidade = parseInt(document.getElementById("quantidade").value);

    // Validação básica
    if (!nome || !descricao || preco < 0 || quantidade < 0) {
        showMessage("Dados inválidos!", "error");
        return;
    }

    const dados = new URLSearchParams({
        codigo,
        nome,
        descricao,
        preco,
        quantidade
    });

    const url = codigo ? "editar.php" : "salvar.php";

    try {
        const res = await fetch(url, {
            method: "POST",
            body: dados
        });
        const texto = (await res.text()).trim();

        if (texto === "ok" || texto === "sucesso") {
            showMessage("Operação realizada com sucesso!", "success");
            form.reset();
            carregarProdutos();
        } else {
            showMessage("Erro: " + texto, "error");
        }
    } catch (err) {
        showMessage("Erro na comunicação com o servidor!", "error");
        console.error(err);
    }
});

// Renderiza a tabela
function render() {
    lista.innerHTML = "";

    const busca = inputPesquisa.value.toLowerCase();

    produtos
        .filter(p => p.nome.toLowerCase().includes(busca))
        .forEach(produto => {
            const tr = document.createElement("tr");

            if (produto.quantidade < 5) {
                tr.classList.add("low-stock");
            }

            tr.innerHTML = `
                <td>${produto.codigo}</td>
                <td>${produto.nome}</td>
                <td>${produto.descricao}</td>
                <td>R$ ${parseFloat(produto.preco).toFixed(2)}</td>
                <td>${produto.quantidade}</td>
            `;

            const tdAcoes = document.createElement("td");

            // Botão Editar
            const btnEditar = document.createElement("button");
            btnEditar.textContent = "Editar";
            btnEditar.addEventListener("click", () => editar(produto));

            // Botão Excluir
            const btnExcluir = document.createElement("button");
            btnExcluir.textContent = "Excluir";
            btnExcluir.addEventListener("click", () => remover(produto.codigo));

            tdAcoes.appendChild(btnEditar);
            tdAcoes.appendChild(btnExcluir);
            tr.appendChild(tdAcoes);

            lista.appendChild(tr);
        });
}

// Preenche formulário para edição
function editar(produto) {
    document.getElementById("codigo").value = produto.codigo;
    document.getElementById("nome").value = produto.nome;
    document.getElementById("descricao").value = produto.descricao;
    document.getElementById("preco").value = produto.preco;
    document.getElementById("quantidade").value = produto.quantidade;
}

// Remove produto
async function remover(codigo) {
    if (!confirm("Tem certeza que deseja excluir?")) return;

    try {
        const res = await fetch("excluir.php", {
            method: "POST",
            body: new URLSearchParams({ codigo })
        });
        const texto = (await res.text()).trim();

        if (texto === "ok") {
            showMessage("Produto removido!", "success");
            carregarProdutos();
        } else {
            showMessage("Erro ao excluir: " + texto, "error");
        }
    } catch (err) {
        showMessage("Erro na comunicação com o servidor!", "error");
        console.error(err);
    }
}

// Mensagens na tela
function showMessage(texto, tipo) {
    messageDiv.innerHTML = `<div class="message ${tipo}">${texto}</div>`;
    setTimeout(() => messageDiv.innerHTML = "", 3000);
}

// Busca em tempo real
inputPesquisa.addEventListener("input", render);

// Inicializa tabela
carregarProdutos();