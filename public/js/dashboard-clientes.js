/* ================= clientes e veículos ================= */
var CLIENTES = [];
var CLIENTES_META = { current_page: 1, last_page: 1, total: 0 };
var VEICULOS_META = { current_page: 1, last_page: 1, total: 0 };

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
        CLIENTES_META = { current_page: 1, last_page: 1, total: 0 };
        renderClientes();
        atualizarPaginacaoClientes();
        return Promise.resolve();
    }
    var search = document.getElementById("busca-clientes").value.trim();
    var query = new URLSearchParams({ oficina_id: oficinaId, page: page || 1, search: search });
    tbody.innerHTML = '<tr><td colspan="5">Carregando clientes…</td></tr>';
    return apiRequest("/clientes?" + query.toString()).then(function (data) {
        CLIENTES = data.data || [];
        CLIENTES_META = data;
        renderClientes();
        atualizarPaginacaoClientes();
    }).catch(function (error) {
        CLIENTES = [];
        CLIENTES_META = { current_page: 1, last_page: 1, total: 0 };
        renderClientes();
        atualizarPaginacaoClientes();
        toast(error.message);
    });
}

function atualizarPaginacao(tableId, meta, loadPage, singular) {
    var table = document.getElementById(tableId);
    if (!table) return;
    var area = table.parentElement.querySelector(".pagination");
    var info = area.querySelector(".info");
    var controls = area.querySelector(".controls");
    info.textContent = meta.total
        ? "Mostrando " + meta.from + "–" + meta.to + " de " + meta.total + " " + singular
        : "Nenhum " + singular.replace(/s$/, "") + " encontrado";
    controls.replaceChildren();

    var previous = document.createElement("button");
    previous.type = "button";
    previous.setAttribute("aria-label", "Página anterior");
    previous.textContent = "‹";
    previous.disabled = (meta.current_page || 1) <= 1;
    previous.onclick = function () { loadPage((meta.current_page || 1) - 1); };

    var page = document.createElement("span");
    page.className = "info";
    page.textContent = "Página " + (meta.current_page || 1) + " de " + (meta.last_page || 1);

    var next = document.createElement("button");
    next.type = "button";
    next.setAttribute("aria-label", "Próxima página");
    next.textContent = "›";
    next.disabled = (meta.current_page || 1) >= (meta.last_page || 1);
    next.onclick = function () { loadPage((meta.current_page || 1) + 1); };
    controls.append(previous, page, next);
}

function atualizarPaginacaoClientes() {
    atualizarPaginacao("tabela-clientes", CLIENTES_META, carregarClientes, "clientes");
}

function acoesRegistro(label, onEdit, onDelete) {
    var actions = document.createElement("div");
    actions.className = "cell-actions";
    var edit = document.createElement("button");
    edit.type = "button";
    edit.className = "icon-btn";
    edit.setAttribute("aria-label", "Editar " + label);
    edit.innerHTML = '<svg class="ic" viewBox="0 0 24 24"><path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>';
    edit.onclick = onEdit;
    var remove = document.createElement("button");
    remove.type = "button";
    remove.className = "icon-btn";
    remove.setAttribute("aria-label", "Excluir " + label);
    remove.innerHTML = '<svg class="ic" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6"/></svg>';
    remove.onclick = onDelete;
    actions.append(edit, remove);
    return actions;
}

function renderClientes() {
    var tbody = document.querySelector("#tabela-clientes tbody");
    tbody.replaceChildren();
    if (!CLIENTES.length) {
        var empty = document.createElement("tr");
        empty.innerHTML = '<td colspan="5">Nenhum cliente encontrado.</td>';
        tbody.appendChild(empty);
        return;
    }
    CLIENTES.forEach(function (cliente) {
        var tr = document.createElement("tr");
        var name = document.createElement("td");
        var primary = document.createElement("span");
        primary.className = "main-cell";
        primary.textContent = cliente.name;
        var cpf = document.createElement("div");
        cpf.className = "sub-cell mono";
        cpf.textContent = "CPF " + (cliente.cpf || "—");
        name.append(primary, cpf);
        var contact = document.createElement("td");
        contact.dataset.label = "Contato";
        var phone = document.createElement("span");
        phone.className = "mono";
        phone.textContent = cliente.telefone;
        var email = document.createElement("div");
        email.className = "sub-cell";
        email.textContent = cliente.email || "—";
        contact.append(phone, email);
        var vehicles = document.createElement("td");
        vehicles.dataset.label = "Veículos";
        var count = cliente.veiculos_count || 0;
        vehicles.textContent = count + (count === 1 ? " veículo" : " veículos");
        var lastOrder = document.createElement("td");
        lastOrder.dataset.label = "Última OS";
        lastOrder.className = "mono";
        lastOrder.textContent = "—";
        var actions = document.createElement("td");
        actions.dataset.label = "Ações";
        actions.appendChild(acoesRegistro(cliente.name, function () { editarCliente(cliente.id); }, function () { excluirCliente(cliente.id); }));
        tr.append(name, contact, vehicles, lastOrder, actions);
        tbody.appendChild(tr);
    });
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
    abrirModalCliente();
}

function excluirCliente(id) {
    var cliente = CLIENTES.find(function (item) { return item.id === id; });
    if (!cliente || !window.confirm("Excluir o cliente " + cliente.name + "?")) return;
    apiRequest("/clientes/" + id, {
        method: "DELETE",
        body: JSON.stringify({ oficina_id: oficinaSelecionada() }),
    }).then(function () {
        toast("Cliente excluído com sucesso.");
        carregarClientes(CLIENTES_META.current_page || 1);
        carregarVeiculos(VEICULOS_META.current_page || 1);
    }).catch(function (error) { toast(error.message); });
}

function carregarClientesNoSelect(selectedId) {
    var query = new URLSearchParams({ oficina_id: oficinaSelecionada(), per_page: 1000 });
    var select = document.getElementById("nv-cliente");
    var error = document.getElementById("veiculos-form-error");
    select.replaceChildren(new Option("Carregando clientes…", ""));
    error.textContent = "";
    return apiRequest("/clientes?" + query.toString()).then(function (data) {
        select.replaceChildren(new Option("Selecione um cliente", ""));
        (data.data || []).forEach(function (cliente) { select.add(new Option(cliente.name, cliente.id)); });
        if (selectedId) select.value = String(selectedId);
        if (!data.data || data.data.length === 0) {
            error.textContent = "Cadastre um cliente nesta oficina antes de adicionar um veículo.";
        }
        return data.data || [];
    }).catch(function (requestError) {
        error.textContent = requestError.message;
        return [];
    });
}

function abrirModalVeiculos() {
    if (!oficinaSelecionada()) {
        toast("Cadastre ou selecione uma oficina antes de adicionar veículos.");
        return;
    }
    document.getElementById("form-veiculo").reset();
    document.getElementById("veiculo-id").value = "";
    document.getElementById("veiculo-modal-titulo").textContent = "Novo veículo";
    document.querySelector("#form-veiculo button[type=submit]").textContent = "Cadastrar veículo";
    abrirModal("modal-veiculo");
    carregarClientesNoSelect();
}

function carregarVeiculos(page) {
    var oficinaId = oficinaSelecionada();
    if (!oficinaId) {
        VEICULOS = [];
        VEICULOS_META = { current_page: 1, last_page: 1, total: 0 };
        renderVeiculos();
        atualizarPaginacaoVeiculos();
        return Promise.resolve();
    }
    var input = document.getElementById("busca-veiculos");
    var query = new URLSearchParams({
        oficina_id: oficinaId,
        page: page || 1,
        search: input ? input.value.trim() : "",
    });
    document.querySelector("#tabela-veiculos tbody").innerHTML = '<tr><td colspan="6">Carregando veículos…</td></tr>';
    return apiRequest("/veiculos?" + query.toString()).then(function (data) {
        VEICULOS = data.data || [];
        VEICULOS_META = data;
        renderVeiculos();
        atualizarPaginacaoVeiculos();
    }).catch(function (error) {
        VEICULOS = [];
        VEICULOS_META = { current_page: 1, last_page: 1, total: 0 };
        renderVeiculos();
        atualizarPaginacaoVeiculos();
        toast(error.message);
    });
}

function atualizarPaginacaoVeiculos() {
    atualizarPaginacao("tabela-veiculos", VEICULOS_META, carregarVeiculos, "veículos");
}

function renderVeiculos() {
    var tbody = document.querySelector("#tabela-veiculos tbody");
    tbody.replaceChildren();
    if (!VEICULOS.length) {
        var empty = document.createElement("tr");
        empty.innerHTML = '<td colspan="6">Nenhum veículo encontrado.</td>';
        tbody.appendChild(empty);
        return;
    }
    VEICULOS.forEach(function (veiculo) {
        var tr = document.createElement("tr");
        var model = document.createElement("td");
        var main = document.createElement("span");
        main.className = "main-cell";
        main.textContent = [veiculo.marca, veiculo.modelo].filter(Boolean).join(" ");
        model.appendChild(main);
        var plate = document.createElement("td");
        plate.dataset.label = "Placa";
        var plateText = document.createElement("span");
        plateText.className = "plate";
        plateText.textContent = veiculo.placa;
        plate.appendChild(plateText);
        var client = document.createElement("td");
        client.dataset.label = "Cliente";
        client.textContent = veiculo.cliente ? veiculo.cliente.name : "—";
        var yearColor = document.createElement("td");
        yearColor.dataset.label = "Ano / cor";
        yearColor.textContent = veiculo.ano + " · " + (veiculo.cor || "—");
        var km = document.createElement("td");
        km.dataset.label = "Km";
        km.className = "mono";
        km.textContent = veiculo.km == null ? "—" : Number(veiculo.km).toLocaleString("pt-BR") + " km";
        var actions = document.createElement("td");
        actions.dataset.label = "Ações";
        actions.appendChild(acoesRegistro(veiculo.placa, function () { editarVeiculo(veiculo.id); }, function () { excluirVeiculo(veiculo.id); }));
        tr.append(model, plate, client, yearColor, km, actions);
        tbody.appendChild(tr);
    });
}

function editarVeiculo(id) {
    var veiculo = VEICULOS.find(function (item) { return item.id === id; });
    if (!veiculo) return;
    document.getElementById("form-veiculo").reset();
    document.getElementById("veiculo-id").value = veiculo.id;
    document.getElementById("veiculo-modal-titulo").textContent = "Editar veículo";
    document.querySelector("#form-veiculo button[type=submit]").textContent = "Salvar alterações";
    document.getElementById("nv-marca").value = veiculo.marca;
    document.getElementById("nv-modelo").value = veiculo.modelo;
    document.getElementById("nv-ano").value = veiculo.ano;
    document.getElementById("nv-cor").value = veiculo.cor || "";
    document.getElementById("nv-placa").value = veiculo.placa;
    document.getElementById("nv-km").value = veiculo.km == null ? "" : veiculo.km;
    abrirModal("modal-veiculo");
    carregarClientesNoSelect(veiculo.cliente_id);
}

function excluirVeiculo(id) {
    var veiculo = VEICULOS.find(function (item) { return item.id === id; });
    if (!veiculo || !window.confirm("Excluir o veículo " + veiculo.placa + "?")) return;
    apiRequest("/veiculos/" + id, {
        method: "DELETE",
        body: JSON.stringify({ oficina_id: oficinaSelecionada() }),
    }).then(function () {
        toast("Veículo excluído com sucesso.");
        carregarVeiculos(VEICULOS_META.current_page || 1);
        carregarClientes(CLIENTES_META.current_page || 1);
    }).catch(function (error) { toast(error.message); });
}

function filtrarTabela(input, tabelaId) {
    if (tabelaId === "tabela-clientes") {
        clearTimeout(window.clientesSearchTimer);
        window.clientesSearchTimer = setTimeout(function () { carregarClientes(1); }, 250);
    } else if (tabelaId === "tabela-veiculos") {
        clearTimeout(window.veiculosSearchTimer);
        window.veiculosSearchTimer = setTimeout(function () { carregarVeiculos(1); }, 250);
    }
}
