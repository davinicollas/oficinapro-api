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
        var form = e.target;
        var error = document.getElementById("cliente-form-error");
        var id = document.getElementById("cliente-id").value;
        var payload = {
            name: document.getElementById("nc-nome").value.trim(),
            telefone: document.getElementById("nc-tel").value.trim(),
            cpf: document.getElementById("nc-cpf").value.trim() || null,
            email: document.getElementById("nc-email").value.trim() || null,
            oficina_id: oficinaSelecionada(),
        };
        error.textContent = "";
        var submit = form.querySelector('button[type="submit"]');
        submit.disabled = true;
        apiRequest(id ? "/clientes/" + id : "/clientes", {
            method: id ? "PUT" : "POST",
            body: JSON.stringify(payload),
        }).then(function () {
            fecharModal("modal-cliente");
            form.reset();
            document.getElementById("cliente-id").value = "";
            document.querySelector("#form-cliente button[type=submit]").textContent = "Salvar cliente";
            document.querySelector("#modal-cliente h3").textContent = "Novo cliente";
            toast(id ? "Cliente atualizado com sucesso!" : "Cliente cadastrado com sucesso!");
            return carregarClientes(CLIENTES_META.current_page || 1);
        }).catch(function (requestError) {
            error.textContent = requestError.message;
        }).finally(function () {
            submit.disabled = false;
        });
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
