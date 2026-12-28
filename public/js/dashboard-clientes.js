/* ================= clientes / veículos ================= */
var CLIENTES = [];
var CLIENTES_META = { current_page: 1, last_page: 1, total: 0 };

function oficinaSelecionada() {
    var select = document.getElementById("select-oficina");
    return select && select.value ? select.value : (OFICINAS_API[0] && OFICINAS_API[0].id);
}

function abrirModalCliente() {
    if (!oficinaSelecionada()) {
        toast("Cadastre ou selecione uma oficina antes de adicionar clientes.");
        return;
    }
    document.getElementById("cliente-form-error").textContent = "";
    abrirModal("modal-cliente");
}

function carregarClientes(page) {
    var oficinaId = oficinaSelecionada();
    var tbody = document.querySelector("#tabela-clientes tbody");
    if (!oficinaId) {
        CLIENTES = [];
        renderClientes();
        atualizarPaginacaoClientes();
        return Promise.resolve();
    }
    var busca = document.getElementById("busca-clientes").value.trim();
    var query = new URLSearchParams({ oficina_id: oficinaId, page: page || 1, search: busca });
    tbody.innerHTML = '<tr><td colspan="5">Carregando clientes…</td></tr>';
    return apiRequest("/clientes?" + query.toString())
        .then(function (data) {
            CLIENTES = data.data || [];
            CLIENTES_META = data;
            renderClientes();
            atualizarPaginacaoClientes();
        })
        .catch(function (error) {
            CLIENTES = [];
            renderClientes();
            atualizarPaginacaoClientes();
            toast(error.message);
        });
}

function atualizarPaginacaoClientes() {
    var info = document.querySelector(".table-wrap .pagination .info");
    var controles = document.querySelector(".table-wrap .pagination .controls");
    if (!info || !controles) return;
    info.textContent = CLIENTES_META.total
        ? "Mostrando " + CLIENTES_META.from + "–" + CLIENTES_META.to + " de " + CLIENTES_META.total + " clientes"
        : "Nenhum cliente encontrado";
    var anterior = document.createElement("button");
    anterior.type = "button";
    anterior.setAttribute("aria-label", "Página anterior");
    anterior.textContent = "‹";
    anterior.disabled = CLIENTES_META.current_page <= 1;
    anterior.onclick = function () { carregarClientes(CLIENTES_META.current_page - 1); };
    var pagina = document.createElement("span");
    pagina.className = "info";
    pagina.textContent = "Página " + (CLIENTES_META.current_page || 1) + " de " + (CLIENTES_META.last_page || 1);
    var proxima = document.createElement("button");
    proxima.type = "button";
    proxima.setAttribute("aria-label", "Próxima página");
    proxima.textContent = "›";
    proxima.disabled = CLIENTES_META.current_page >= CLIENTES_META.last_page;
    proxima.onclick = function () { carregarClientes(CLIENTES_META.current_page + 1); };
    controles.replaceChildren(anterior, pagina, proxima);
}

function acoesCliente(cliente) {
    var div = document.createElement("div");
    div.className = "cell-actions";
    var editar = document.createElement("button");
    editar.className = "icon-btn";
    editar.type = "button";
    editar.setAttribute("aria-label", "Editar " + cliente.name);
    editar.innerHTML = '<svg class="ic" viewBox="0 0 24 24"><path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>';
    editar.onclick = function () { editarCliente(cliente.id); };
    var excluir = document.createElement("button");
    excluir.className = "icon-btn";
    excluir.type = "button";
    excluir.setAttribute("aria-label", "Excluir " + cliente.name);
    excluir.innerHTML = '<svg class="ic" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6"/></svg>';
    excluir.onclick = function () { excluirCliente(cliente.id); };
    div.append(editar, excluir);
    return div;
}

function acoes(nome) {
    return '<div class="cell-actions"><button class="icon-btn" type="button" aria-label="Editar ' + esc(nome) + '" onclick="toast(\'Edição de veículo indisponível\')">✎</button><button class="icon-btn" type="button" aria-label="Excluir ' + esc(nome) + '" onclick="toast(\'Exclusão de veículo indisponível\')">×</button></div>';
}

function renderClientes() {
    var tbody = document.querySelector("#tabela-clientes tbody");
    tbody.replaceChildren();
    if (!CLIENTES.length) {
        var vazio = document.createElement("tr");
        vazio.innerHTML = '<td colspan="5">Nenhum cliente encontrado.</td>';
        tbody.appendChild(vazio);
        return;
    }
    CLIENTES.forEach(function (cliente) {
        var tr = document.createElement("tr");
        var nome = document.createElement("td");
        var principal = document.createElement("span");
        principal.className = "main-cell";
        principal.textContent = cliente.name;
        var cpf = document.createElement("div");
        cpf.className = "sub-cell mono";
        cpf.textContent = "CPF " + (cliente.cpf || "—");
        nome.append(principal, cpf);
        var contato = document.createElement("td");
        contato.dataset.label = "Contato";
        var telefone = document.createElement("span");
        telefone.className = "mono";
        telefone.textContent = cliente.telefone;
        var email = document.createElement("div");
        email.className = "sub-cell";
        email.textContent = cliente.email || "—";
        contato.append(telefone, email);
        var veiculos = document.createElement("td");
        veiculos.dataset.label = "Veículos";
        veiculos.textContent = (cliente.veiculos_count || 0) + ((cliente.veiculos_count || 0) === 1 ? " veículo" : " veículos");
        var ultima = document.createElement("td");
        ultima.dataset.label = "Última OS";
        ultima.className = "mono";
        ultima.textContent = "—";
        var acoes = document.createElement("td");
        acoes.dataset.label = "Ações";
        acoes.appendChild(acoesCliente(cliente));
        tr.append(nome, contato, veiculos, ultima, acoes);
        tbody.appendChild(tr);
    });
}

function renderVeiculos() {
    document.querySelector("#tabela-veiculos tbody").innerHTML = VEICULOS.map(function (v) {
        return '<tr><td><span class="main-cell">' + esc(v.modelo) + '</span></td>' +
            '<td data-label="Placa"><span class="plate">' + esc(v.placa) + '</span></td>' +
            '<td data-label="Cliente">' + esc(v.cliente) + '</td>' +
            '<td data-label="Ano / cor">' + v.ano + ' · ' + esc(v.cor) + '</td>' +
            '<td data-label="Km" class="mono">' + esc(v.km) + '</td>' +
            '<td data-label="Ações">' + acoes(v.modelo) + '</td></tr>';
    }).join("");
}

function filtrarTabela(input, tabelaId) {
    if (tabelaId !== "tabela-clientes") {
        var q = input.value.toLowerCase();
        document.querySelectorAll("#" + tabelaId + " tbody tr").forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? "" : "none";
        });
        return;
    }
    clearTimeout(window.clientesSearchTimer);
    window.clientesSearchTimer = setTimeout(function () { carregarClientes(1); }, 250);
}

function editarCliente(id) {
    var cliente = CLIENTES.find(function (item) { return item.id === id; });
    if (!cliente) return;
    document.getElementById("cliente-id").value = cliente.id;
    document.getElementById("nc-nome").value = cliente.name;
    document.getElementById("nc-tel").value = cliente.telefone;
    document.getElementById("nc-cpf").value = cliente.cpf || "";
    document.getElementById("nc-email").value = cliente.email || "";
    document.querySelector("#form-cliente button[type=submit]").textContent = "Salvar alterações";
    document.querySelector("#modal-cliente h3").textContent = "Editar cliente";
    abrirModal("modal-cliente");
}

function excluirCliente(id) {
    var cliente = CLIENTES.find(function (item) { return item.id === id; });
    if (!cliente || !window.confirm("Excluir o cliente " + cliente.name + "?")) return;
    apiRequest("/clientes/" + id, {
        method: "DELETE",
        body: JSON.stringify({ oficina_id: oficinaSelecionada() }),
    }).then(function () {
        toast("Cliente excluído com sucesso.");
        carregarClientes(CLIENTES_META.current_page);
    }).catch(function (error) { toast(error.message); });
}
