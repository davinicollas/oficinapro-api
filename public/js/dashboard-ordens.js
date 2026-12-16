/* ================= ordens: lista ================= */
var filtroStatus = "todas";
function renderOS() {
    var q = (document.getElementById("busca-os").value || "").toLowerCase();
    var rows = ORDENS.filter(function (o) {
        var okStatus = filtroStatus === "todas" || o.status === filtroStatus;
        var texto = (
            o.n +
            " " +
            o.cliente +
            " " +
            o.veiculo +
            " " +
            o.placa +
            " " +
            o.servico
        ).toLowerCase();
        return okStatus && texto.indexOf(q) > -1;
    });
    var tbody = document.querySelector("#tabela-os tbody");
    tbody.innerHTML = rows
        .map(function (o) {
            var st = STATUS[o.status];
            return (
                '<tr class="clickable" onclick="abrirOS(' +
                o.n +
                ')">' +
                '<td><span class="main-cell mono">#' +
                o.n +
                "</span></td>" +
                '<td data-label="Cliente"><span class="main-cell">' +
                esc(o.cliente) +
                '</span><div class="sub-cell">' +
                esc(o.veiculo) +
                " · " +
                esc(o.placa) +
                "</div></td>" +
                '<td data-label="Serviço">' +
                esc(o.servico) +
                "</td>" +
                '<td data-label="Status"><span class="pill ' +
                st.pill +
                '">' +
                st.label +
                "</span></td>" +
                '<td data-label="Entrada" class="mono">' +
                o.entrada +
                "</td>" +
                '<td data-label="Previsão" class="mono">' +
                o.previsao +
                "</td>" +
                '<td data-label="Total" style="text-align:right" class="mono">' +
                brl(o.total) +
                "</td></tr>"
            );
        })
        .join("");
    document
        .getElementById("os-vazia")
        .classList.toggle("hidden", rows.length > 0);
    document.getElementById("os-info").textContent =
        "Mostrando " + rows.length + " de 86 ordens";
}
function chipOS(btn) {
    document.querySelectorAll("#chips-os .chip").forEach(function (c) {
        c.classList.remove("active");
    });
    btn.classList.add("active");
    filtroStatus = btn.getAttribute("data-status");
    renderOS();
}
function filtrarOS() {
    renderOS();
}

/* ================= ordens: detalhe / nova ================= */
var ITENS_PADRAO = [
    {
        desc: "Kit de embreagem (platô, disco e rolamento)",
        tipo: "peca",
        qtd: 1,
        valor: 780,
    },
    { desc: "Óleo do câmbio 75W90 (litro)", tipo: "peca", qtd: 2, valor: 65 },
    { desc: "Retentor do volante do motor", tipo: "peca", qtd: 1, valor: 90 },
    {
        desc: "Mão de obra — troca da embreagem",
        tipo: "mao",
        qtd: 1,
        valor: 850,
    },
];
function renderItens(itens) {
    var tbody = document.querySelector("#tabela-itens tbody");
    tbody.innerHTML = itens
        .map(function (it) {
            return itemRow(it);
        })
        .join("");
    calcOS();
}
function itemRow(it) {
    return (
        "<tr>" +
        '<td><input class="input" value="' +
        esc(it.desc) +
        '" placeholder="Descrição do item" oninput="calcOS()"></td>' +
        '<td><select class="input tipo" onchange="calcOS()">' +
        '<option value="peca"' +
        (it.tipo === "peca" ? " selected" : "") +
        ">Peça</option>" +
        '<option value="mao"' +
        (it.tipo === "mao" ? " selected" : "") +
        ">Mão de obra</option></select></td>" +
        '<td><input class="input qtd mono" type="number" min="1" step="1" value="' +
        it.qtd +
        '" oninput="calcOS()"></td>' +
        '<td><input class="input price mono" type="number" min="0" step="0.01" value="' +
        it.valor +
        '" oninput="calcOS()"></td>' +
        '<td class="mono subtotal" style="text-align:right;font-weight:600">R$ 0,00</td>' +
        '<td><button type="button" class="icon-btn" aria-label="Remover item" onclick="this.closest(\'tr\').remove();calcOS()">' +
        '<svg class="ic" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></button></td></tr>'
    );
}
function addItem() {
    var tbody = document.querySelector("#tabela-itens tbody");
    tbody.insertAdjacentHTML(
        "beforeend",
        itemRow({ desc: "", tipo: "peca", qtd: 1, valor: 0 }),
    );
    var inputs = tbody.querySelectorAll("tr:last-child input");
    if (inputs[0]) inputs[0].focus();
    calcOS();
}
function calcOS() {
    var pecas = 0,
        mao = 0;
    document.querySelectorAll("#tabela-itens tbody tr").forEach(function (tr) {
        var qtd = parseFloat(tr.querySelector(".qtd").value) || 0;
        var valor = parseFloat(tr.querySelector(".price").value) || 0;
        var tipo = tr.querySelector(".tipo").value;
        var sub = qtd * valor;
        tr.querySelector(".subtotal").textContent = brl(sub);
        if (tipo === "peca") pecas += sub;
        else mao += sub;
    });
    var desconto =
        parseFloat(document.getElementById("os-desconto").value) || 0;
    document.getElementById("tot-pecas").textContent = brl(pecas);
    document.getElementById("tot-mao").textContent = brl(mao);
    document.getElementById("tot-geral").textContent = brl(
        Math.max(pecas + mao - desconto, 0),
    );
}
function statusPill(v) {
    var pill = document.getElementById("os-pill");
    pill.className = "pill " + STATUS[v].pill;
    pill.textContent = STATUS[v].label;
}
function abrirOS(n) {
    var o = ORDENS.filter(function (x) {
        return x.n === n;
    })[0];
    document.getElementById("os-titulo").textContent = "Ordem de serviço #" + n;
    document.getElementById("os-subtitulo").textContent = o
        ? o.cliente + " · " + o.veiculo + " · " + o.placa
        : "";
    if (o) {
        document.getElementById("os-status").value = o.status;
        statusPill(o.status);
    }
    renderItens(ITENS_PADRAO);
    showView("os-detalhe");
}
function novaOS() {
    document.getElementById("os-titulo").textContent = "Nova ordem de serviço";
    document.getElementById("os-subtitulo").textContent =
        "Preencha cliente, veículo e os itens do serviço";
    document.getElementById("os-status").value = "aberta";
    statusPill("aberta");
    document.getElementById("os-desconto").value = 0;
    renderItens([{ desc: "", tipo: "mao", qtd: 1, valor: 0 }]);
    showView("os-detalhe");
}
document.getElementById("form-os").addEventListener("submit", function (e) {
    e.preventDefault();
    toast("Ordem de serviço salva com sucesso!");
    showView("ordens");
});
