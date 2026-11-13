function habilitarCamposModal(flag) {
    $("#cidade_modal").prop("disabled", flag)
    $("#estado_modal").prop("disabled", flag)
}

function limparFormularioCepModal() {
    //Limpa valores do formulário de cep.
    document.getElementById('rua_modal').value = "";
    document.getElementById('bairro_modal').value = "";
    document.getElementById('cidade_modal').value = "";
    document.getElementById('estado_modal').value = "";
    document.getElementById('cep_modal').value = "";
   $("#cep_modal").focus('');
}

function meuCallbackModal(conteudo) {
    if (!("erro" in conteudo)) {
        //Atualiza os campos com os valores.
        document.getElementById('rua_modal').value = (conteudo.logradouro);
        document.getElementById('bairro_modal').value = (conteudo.bairro);
        document.getElementById('cidade_modal').value = (conteudo.localidade);
        document.getElementById('estado_modal').value = (conteudo.uf);
        habilitarCamposModal(true)

    } //end if.
    else {
        //CEP não Encontrado.
        habilitarCamposModal(false)
        limparFormularioCepModal();
        MostrarMensagem(-2);
    }
}

function pesquisaCepMODAL(valor) {

    //Nova variável "cep" somente com dígitos.
    var cep = valor.replace(/\D/g, '');

    //Verifica se campo cep possui valor informado.
    if (cep != "") {

        //Expressão regular para validar o CEP.
        var validacep = /^[0-9]{8}$/;

        //Valida o formato do CEP.
        if (validacep.test(cep)) {

            //Preenche os campos com "..." enquanto consulta webservice.
            document.getElementById('rua_modal').value = "...";
            document.getElementById('bairro_modal').value = "...";
            document.getElementById('cidade_modal').value = "...";
            document.getElementById('estado_modal').value = "...";

            //Cria um elemento javascript.
            var script = document.createElement('script');

            //Sincroniza com o callback.
            script.src = 'https://viacep.com.br/ws/' + cep + '/json/?callback=meuCallbackModal';

            //Insere script no documento e carrega o conteúdo.
            document.body.appendChild(script);

        } //end if.
        else {
            //cep é inválido.
            limparFormularioCepModal();
            MostrarMensagem(-3);;
        }
    } //end if.
    else {
        //cep sem valor, limpa formulário.
        limparFormularioCepModal();
    }
};