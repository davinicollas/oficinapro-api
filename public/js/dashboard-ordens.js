/* Ordens de serviço persistidas pela API. */
var filtroStatus = "todas";
var ordemEditando = null;
var ordensCarregadas = [];
var STATUS = {
    aberta: { label: "Aberta", pill: "aberta" },
    andamento: { label: "Em andamento", pill: "andamento" },
    peca: { label: "Aguardando peça", pill: "peca" },
    concluida: { label: "Concluída", pill: "concluida" },
};
function oficinaSelecionada() {
    return document.getElementById("select-oficina")?.value || "";
}
function carregarOrdens() {
    var oficinaId = oficinaSelecionada();
    if (!oficinaId || typeof apiRequest !== "function") return;
    apiRequest(
        "/ordens-servico?oficina_id=" +
            encodeURIComponent(oficinaId) +
            "&per_page=100",
    )
        .then(function (data) {
            ordensCarregadas = data.data || [];
            renderOS();
        })
        .catch(function (error) {
            toast(error.message);
        });
}
function renderOS() {
    var busca = (
        document.getElementById("busca-os")?.value || ""
    ).toLowerCase();
    var rows = ordensCarregadas.filter(function (o) {
        var st = filtroStatus === "todas" || o.status === filtroStatus;
        var texto = [
            o.id,
            o.cliente?.name,
            o.veiculo?.placa,
            o.veiculo?.marca,
            o.veiculo?.modelo,
            o.descricao,
        ]
            .join(" ")
            .toLowerCase();
        return st && texto.includes(busca);
    });
    var tbody = document.querySelector("#tabela-os tbody");
    if (!tbody) return;
    tbody.innerHTML = rows
        .map(function (o) {
            var status = STATUS[o.status] || STATUS.aberta;
            var total = Number(o.total || 0).toLocaleString("pt-BR", {
                style: "currency",
                currency: "BRL",
            });

            var dataEntrada = new Date(o.data_entrada).toLocaleDateString(
                    "pt-BR",
                ),
                dataPrevista = new Date(o.data_previsao).toLocaleDateString(
                    "pt-BR",
                );

            return (
                '<tr class="clickable" onclick="abrirOS(' +
                o.id +
                ')"><td><span class="main-cell mono">#' +
                o.id +
                '</span></td><td data-label="Cliente"><span class="main-cell">' +
                esc(o.cliente.name) +
                '</span><div class="sub-cell">' +
                esc(o.veiculo.modelo) +
                " · " +
                esc(o.veiculo.placa) +
                '</div></td><td data-label="Serviço">' +
                esc(o.descricao) +
                '</td><td data-label="Status"><span class="pill ' +
                status.pill +
                '">' +
                status.label +
                '</span></td><td data-label="Entrada" class="mono">' +
                dataEntrada +
                '</td><td data-label="Previsão" class="mono">' +
                (dataPrevista || "—") +
                '</td><td data-label="Total" style="text-align:right" class="mono">' +
                total +
                "</td></tr>"
            );
        })
        .join("");
    var info = document
        .querySelector("#tabela-os")
        .closest(".table-wrap")
        ?.querySelector(".pagination .info");
    if (info)
        info.textContent = rows.length
            ? "Mostrando " + rows.length + " ordens"
            : "Nenhuma ordem encontrada";
}
function chipOS(btn) {
    document.querySelectorAll("#chips-os .chip").forEach(function (c) {
        c.classList.remove("active");
    });
    btn.classList.add("active");
    filtroStatus = btn.dataset.status;
    renderOS();
}
function filtrarOS() {
    renderOS();
}
function itemRow(it) {
    return (
        '<tr><td><input class="input" value="' +
        esc(it.descricao || "") +
        '" placeholder="Descrição do item"></td><td><select class="input tipo"><option value="peca" ' +
        (it.tipo === "peca" ? "selected" : "") +
        '>Peça</option><option value="mao" ' +
        (it.tipo === "mao" ? "selected" : "") +
        '>Mão de obra</option></select></td><td><input class="input qtd mono" type="number" min="1" step="1" value="' +
        (it.quantidade || 1) +
        '"></td><td><input class="input price mono" type="number" min="0" step="0.01" value="' +
        (it.valor_unitario || 0) +
        '"></td><td class="mono subtotal" style="text-align:right;font-weight:600">R$ 0,00</td><td><button type="button" class="icon-btn" aria-label="Remover item" onclick="this.closest(\'tr\').remove();calcOS()">×</button></td></tr>'
    );
}
function renderItens(itens) {
    document.querySelector("#tabela-itens tbody").innerHTML = itens
        .map(itemRow)
        .join("");
    document
        .querySelectorAll("#tabela-itens input, #tabela-itens select")
        .forEach(function (el) {
            el.oninput = calcOS;
            el.onchange = calcOS;
        });
    calcOS();
}
function addItem() {
    var body = document.querySelector("#tabela-itens tbody");
    body.insertAdjacentHTML(
        "beforeend",
        itemRow({
            descricao: "",
            tipo: "mao",
            quantidade: 1,
            valor_unitario: 0,
        }),
    );
    body.lastElementChild
        .querySelectorAll("input, select")
        .forEach(function (el) {
            el.oninput = calcOS;
            el.onchange = calcOS;
        });
    calcOS();
}
function calcOS() {
    var pecas = 0,
        mao = 0;
    document.querySelectorAll("#tabela-itens tbody tr").forEach(function (tr) {
        var sub =
            (Number(tr.querySelector(".qtd").value) || 0) *
            (Number(tr.querySelector(".price").value) || 0);
        tr.querySelector(".subtotal").textContent = sub.toLocaleString(
            "pt-BR",
            { style: "currency", currency: "BRL" },
        );
        if (tr.querySelector(".tipo").value === "peca") pecas += sub;
        else mao += sub;
    });
    var desconto = Number(document.getElementById("os-desconto").value) || 0;
    document.getElementById("tot-pecas").textContent = pecas.toLocaleString(
        "pt-BR",
        { style: "currency", currency: "BRL" },
    );
    document.getElementById("tot-mao").textContent = mao.toLocaleString(
        "pt-BR",
        { style: "currency", currency: "BRL" },
    );
    document.getElementById("tot-geral").textContent = Math.max(
        pecas + mao - desconto,
        0,
    ).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}
function statusPill(value) {
    var status = STATUS[value] || STATUS.aberta,
        pill = document.getElementById("os-pill");
    pill.className = "pill " + status.pill;
    pill.textContent = status.label;
}
function carregarSeletoresOS(clienteId, veiculoId) {
    var oficinaId = oficinaSelecionada(),
        clientes = document.getElementById("os-cliente"),
        veiculos = document.getElementById("os-veiculo");
    if (!oficinaId) {
        toast("Cadastre ou selecione uma oficina antes de criar uma ordem.");
        return Promise.resolve();
    }
    return Promise.all([
        apiRequest("/clientes?oficina_id=" + oficinaId + "&per_page=100"),
        apiRequest("/veiculos?oficina_id=" + oficinaId + "&per_page=100"),
    ]).then(function (result) {
        var cs = result[0].data || [],
            vs = result[1].data || [];
        clientes.innerHTML =
            '<option value="">Selecione um cliente</option>' +
            cs
                .map(function (c) {
                    return (
                        '<option value="' +
                        c.id +
                        '">' +
                        esc(c.name) +
                        "</option>"
                    );
                })
                .join("");
        function fillVehicles() {
            var filtered = vs.filter(function (v) {
                return String(v.cliente_id) === String(clientes.value);
            });
            veiculos.innerHTML =
                '<option value="">Selecione um veículo</option>' +
                filtered
                    .map(function (v) {
                        return (
                            '<option value="' +
                            v.id +
                            '">' +
                            esc(v.marca + " " + v.modelo + " · " + v.placa) +
                            "</option>"
                        );
                    })
                    .join("");
        }
        clientes.onchange = fillVehicles;
        if (clienteId) clientes.value = String(clienteId);
        fillVehicles();
        if (veiculoId) veiculos.value = String(veiculoId);
    });
}
function novaOS() {
    ordemEditando = null;
    document.getElementById("os-titulo").textContent = "Nova ordem de serviço";
    document.getElementById("os-subtitulo").textContent =
        "Preencha cliente, veículo e os itens do serviço";
    document.getElementById("form-os").reset();
    document.getElementById("os-entrada").value = new Date()
        .toISOString()
        .slice(0, 10);
    document.getElementById("os-status").value = "aberta";
    statusPill("aberta");
    carregarSeletoresOS()
        .then(function () {
            renderItens([
                {
                    descricao: "",
                    tipo: "mao",
                    quantidade: 1,
                    valor_unitario: 0,
                },
            ]);
        })
        .catch(function (e) {
            toast(e.message);
        });
    showView("os-detalhe");
}
function abrirOS(id) {
    var o = ordensCarregadas.find(function (item) {
        return item.id === id;
    });
    if (!o) return;
    var dataEntrada = new Date(o.data_entrada).toLocaleDateString("pt-BR"),
        dataPrevista = new Date(o.data_previsao).toLocaleDateString("pt-BR");

    ordemEditando = id;
    document.getElementById("os-titulo").textContent =
        "Ordem de serviço #" + id;
    document.getElementById("os-subtitulo").textContent =
        o.cliente.name + " · " + o.veiculo.modelo + " · " + o.veiculo.placa;
    carregarSeletoresOS(o.cliente_id, o.veiculo_id)
        .then(function () {
            document.getElementById("os-status").value = o.status;
            statusPill(o.status);
            document.getElementById("os-entrada").value = o.data_entrada || "";
            document.getElementById("os-previsao").value =
                o.data_previsao || "";
            document.getElementById("os-descricao").value = o.descricao;
            document.getElementById("os-desconto").value = o.desconto;
            document.getElementById("os-pagamento").value =
                o.forma_pagamento || "";
            document.getElementById("os-observacao").value = o.observacao || "";
            document.getElementById("os-status-history").textContent =
                o.status?.toUpperCase() || "";
            document.getElementById("os-entrada-veiculo").innerHTML =
                "<span><b> Veículo recebido: </b>" + "<small>" + dataEntrada ||
                "" + "</small></span>";
            document.getElementById("os-entrada-orcamento").innerHTML =
                "<span><b> Orçamento aprovado: </b>" +
                    "<small>" +
                    dataEntrada || "" + "</small></span>";
            document.getElementById("os-orcamento-descricao").innerHTML =
                "<span><b> Serviço em execução</b>" +
                "<small>" +
                o.descricao +
                "</small></span>";
            document.getElementById("os-orcamento-entrega").innerHTML =
                "<span><b> Previsão de entrega: </b>" +
                    "<small>" +
                    dataPrevista || "" + "</small></span>";
            renderItens(
                o.itens.map(function (i) {
                    return {
                        descricao: i.descricao,
                        tipo: i.tipo,
                        quantidade: i.quantidade,
                        valor_unitario: i.valor_unitario,
                    };
                }),
            );
            showView("os-detalhe");
        })
        .catch(function (e) {
            toast(e.message);
        });
}
document
    .getElementById("form-os")
    ?.addEventListener("submit", function (event) {
        event.preventDefault();
        var payload = {
            oficina_id: Number(oficinaSelecionada()),
            cliente_id: Number(document.getElementById("os-cliente").value),
            veiculo_id: Number(document.getElementById("os-veiculo").value),
            status: document.getElementById("os-status").value,
            data_entrada: document.getElementById("os-entrada").value,
            data_previsao: document.getElementById("os-previsao").value || null,
            descricao: document.getElementById("os-descricao").value,
            desconto: Number(document.getElementById("os-desconto").value) || 0,
            forma_pagamento:
                document.getElementById("os-pagamento").value || null,
            observacao: document.getElementById("os-observacao").value || null,
            itens: Array.from(
                document.querySelectorAll("#tabela-itens tbody tr"),
            ).map(function (tr) {
                return {
                    descricao: tr.querySelector("td input").value,
                    tipo: tr.querySelector(".tipo").value,
                    quantidade: Number(tr.querySelector(".qtd").value),
                    valor_unitario: Number(tr.querySelector(".price").value),
                };
            }),
        };
        apiRequest(
            "/ordens-servico" + (ordemEditando ? "/" + ordemEditando : ""),
            {
                method: ordemEditando ? "PUT" : "POST",
                body: JSON.stringify(payload),
            },
        )
            .then(function (data) {
                toast(data.message);
                showView("ordens");
                carregarOrdens();
                if (typeof carregarResumoOficina === "function") carregarResumoOficina();
            })
            .catch(function (error) {
                toast(error.message);
            });
    });
document.getElementById("busca-os")?.addEventListener("input", renderOS);
document
    .getElementById("select-oficina")
    ?.addEventListener("change", carregarOrdens);
