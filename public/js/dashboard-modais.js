/* ================= modais ================= */
function abrirModal(id) {
    document.getElementById(id).classList.remove("hidden");
}
function fecharModal(id) {
    document.getElementById(id).classList.add("hidden");
}
document
    .getElementById("form-cliente")
    .addEventListener("submit", function (e) {
        e.preventDefault();
        CLIENTES.unshift({
            nome: document.getElementById("nc-nome").value,
            cpf: "***.***.***-**",
            tel: document.getElementById("nc-tel").value,
            email: document.getElementById("nc-email").value || "—",
            veiculos: 0,
            ultima: "—",
        });
        renderClientes();
        fecharModal("modal-cliente");
        e.target.reset();
        toast("Cliente cadastrado com sucesso!");
    });
document
    .getElementById("form-veiculo")
    .addEventListener("submit", function (e) {
        e.preventDefault();
        var km = document.getElementById("nv-km").value;
        VEICULOS.unshift({
            modelo:
                document.getElementById("nv-marca").value +
                " " +
                document.getElementById("nv-modelo").value,
            placa: document.getElementById("nv-placa").value.toUpperCase(),
            cliente: document.getElementById("nv-cliente").value,
            ano: document.getElementById("nv-ano").value,
            cor: document.getElementById("nv-cor").value || "—",
            km: km ? Number(km).toLocaleString("pt-BR") + " km" : "—",
        });
        renderVeiculos();
        fecharModal("modal-veiculo");
        e.target.reset();
        toast("Veículo cadastrado com sucesso!");
    });
