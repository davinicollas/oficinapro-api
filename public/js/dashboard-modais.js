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
        var form = e.target;
        var id = document.getElementById("veiculo-id").value;
        var error = document.getElementById("veiculos-form-error");
        var kmValue = document.getElementById("nv-km").value;
        var payload = {
            oficina_id: oficinaSelecionada(),
            cliente_id: document.getElementById("nv-cliente").value,
            marca: document.getElementById("nv-marca").value.trim(),
            modelo: document.getElementById("nv-modelo").value.trim(),
            placa: document.getElementById("nv-placa").value.trim().toUpperCase(),
            ano: Number(document.getElementById("nv-ano").value),
            cor: document.getElementById("nv-cor").value.trim() || null,
            km: kmValue ? Number(kmValue) : null,
        };
        error.textContent = "";
        var submit = form.querySelector('button[type="submit"]');
        submit.disabled = true;
        apiRequest(id ? "/veiculos/" + id : "/veiculos", {
            method: id ? "PUT" : "POST",
            body: JSON.stringify(payload),
        }).then(function () {
            fecharModal("modal-veiculo");
            form.reset();
            document.getElementById("veiculo-id").value = "";
            document.getElementById("veiculo-modal-titulo").textContent = "Novo veículo";
            submit.textContent = "Cadastrar veículo";
            toast(id ? "Veículo atualizado com sucesso." : "Veículo cadastrado com sucesso.");
            carregarVeiculos(VEICULOS_META.current_page || 1);
            carregarClientes(CLIENTES_META.current_page || 1);
        }).catch(function (requestError) {
            error.textContent = requestError.message;
        }).finally(function () {
            submit.disabled = false;
        });
    });
