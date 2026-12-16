/* ================= clientes / veículos ================= */
function acoes(nome) {
    return (
        '<div class="cell-actions">' +
        '<button class="icon-btn" aria-label="Editar" onclick="toast(\'Editar ' +
        esc(nome) +
        ' — tela de edição no Laravel\')"><svg class="ic" viewBox="0 0 24 24"><path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg></button>' +
        '<button class="icon-btn" aria-label="Excluir" onclick="toast(\'Excluir pede confirmação antes — nada foi apagado\')"><svg class="ic" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></button></div>'
    );
}
function renderClientes() {
    document.querySelector("#tabela-clientes tbody").innerHTML = CLIENTES.map(
        function (c) {
            return (
                '<tr><td><span class="main-cell">' +
                esc(c.nome) +
                '</span><div class="sub-cell mono">CPF ' +
                esc(c.cpf) +
                "</div></td>" +
                '<td data-label="Contato"><span class="mono">' +
                esc(c.tel) +
                '</span><div class="sub-cell">' +
                esc(c.email) +
                "</div></td>" +
                '<td data-label="Veículos">' +
                c.veiculos +
                (c.veiculos > 1 ? " veículos" : " veículo") +
                "</td>" +
                '<td data-label="Última OS" class="mono">' +
                esc(c.ultima) +
                "</td>" +
                '<td data-label="Ações">' +
                acoes(c.nome) +
                "</td></tr>"
            );
        },
    ).join("");
}
function renderVeiculos() {
    document.querySelector("#tabela-veiculos tbody").innerHTML = VEICULOS.map(
        function (v) {
            return (
                '<tr><td><span class="main-cell">' +
                esc(v.modelo) +
                "</span></td>" +
                '<td data-label="Placa"><span class="plate">' +
                esc(v.placa) +
                "</span></td>" +
                '<td data-label="Cliente">' +
                esc(v.cliente) +
                "</td>" +
                '<td data-label="Ano / cor">' +
                v.ano +
                " · " +
                esc(v.cor) +
                "</td>" +
                '<td data-label="Km" class="mono">' +
                esc(v.km) +
                "</td>" +
                '<td data-label="Ações">' +
                acoes(v.modelo) +
                "</td></tr>"
            );
        },
    ).join("");
}
function filtrarTabela(input, tabelaId) {
    var q = input.value.toLowerCase();
    document
        .querySelectorAll("#" + tabelaId + " tbody tr")
        .forEach(function (tr) {
            tr.style.display =
                tr.textContent.toLowerCase().indexOf(q) > -1 ? "" : "none";
        });
}
