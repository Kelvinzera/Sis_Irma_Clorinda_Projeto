

//#region  CADASTRO_MEDICAMENTO

let LISTA_PRINCIPIO_ATIVO = [];
let LISTA_UNIDADE_CONCENTRACAO = [];

// 5. Monta o array para envio
function MontarComposicoesParaEnvio(containerId = 'containerComposicao') {
    const composicoes = [];
    document.querySelectorAll(`#${containerId} .linha-composicao`).forEach(linha => {
        composicoes.push({
            principio_ativo_id: linha.querySelector('.sel-principio-ativo').value,
            qtd: linha.querySelector('.txt-qtd-composicao').value,
            und_medida_id: linha.querySelector('.sel-und-composicao').value
        });
    });
    return composicoes;
}


async function CadastrarMedicamento(formID) {
    if (NotificarCampos(formID)) {

        // Por se tratar do input do switch, a função "PegarValor" possui uma restrição que é o ".valor".
        const bolleanoControle = document.getElementById("medicamento_controlado").checked;

        const nivel_controle = (PegarValor("id_nivel_controle_medicamento") === "") ? null : PegarValor("id_nivel_controle_medicamento");
        //const und_medida = (PegarValor("id_und_medida_concentracao") === "") ? null : PegarValor("id_und_medida_concentracao");

        const dadosEnviar = {
            endpoint: API_CADASTRAR_MEDICAMENTO,

            nome_medicamento: PegarValor("nome_medicamento"),
            valor_referencia_medicamento: transformarEmInteiro(PegarValor("valor_referencia_medicamento")),
            id_tipo_medicamento: PegarValor("id_tipo_medicamento"),
            id_und_base_estoque_medicamento: PegarValor("id_und_estoque_medicamento"),

            medicamento_controlado: bolleanoControle ? MEDICAMENTO_CONTROLADO : MEDICAMENTO_NAO_CONTROLADO,
            id_nivel_controle_medicamento: nivel_controle,

            composicoes: MontarComposicoesParaEnvio()
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result == 1) {
                CarregarMedicamento();
                LimparCamposFormulario("formMedicamento");

                ocultarDesocultarSelect("div_input_paciente", bolleanoControle);

                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function CarregarMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_MEDICAMENTO,

    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status == "SUCESSO") {
            RenderizarTabelaMedicamento(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }

}

async function AlterarMedicamento(formID) {
    if (NotificarCampos(formID)) {

        const bolleanoControle = document.getElementById("alterar_medicamento_controlado").checked;
        const alterar_nivel_controle = (PegarValor("alterar_id_nivel_controle_medicamento") === "") ? null : PegarValor("alterar_id_nivel_controle_medicamento");

        const dadosEnviar = {
            endpoint: API_ALTERAR_MEDICAMENTO,

            id_medicamento: PegarValor("id_alterar_medicamento"),

            alterar_nome_medicamento: PegarValor("alterar_nome_medicamento"),
            alterar_valor_referencia_medicamento: transformarEmInteiro(PegarValor("alterar_valor_referencia_medicamento")),
            alterar_id_tipo_medicamento: PegarValor("alterar_id_tipo_medicamento"),
            alterar_id_und_base_estoque_medicamento: PegarValor("alterar_id_und_estoque_medicamento"),

            alterar_medicamento_controlado: bolleanoControle ? MEDICAMENTO_CONTROLADO : MEDICAMENTO_NAO_CONTROLADO,
            alterar_id_nivel_controle_medicamento: alterar_nivel_controle,

            composicoes: MontarComposicoesParaEnvio('containerComposicaoAlterar')
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result == 1) {
                FecharModal("alterar_medicamento");
                CarregarMedicamento();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function ExcluirMedicamento() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_MEDICAMENTO,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_medicamento: parseInt(document.getElementById("id_excluir_medicamento").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            FecharModal("excluir_medicamento");
            CarregarMedicamento();
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            if (objDados.result == -8) {
                Mensagem("Não é possível excluir este registro pois ele possui itens vinculados.", COR_MSG_ATENCAO);
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function FiltrarMedicamento() {
    let nomeMedicamento = document.getElementById("filtrar_medicamento").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeMedicamento.trim() === "") {
        CarregarMedicamento();
        return;
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    if (nomeMedicamento.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_MEDICAMENTO,
        nome_medicamento: PegarValor("filtrar_medicamento") // Ajustado de nome_conta para nome_medicamento
    };

    console.log(dadosEnviar);

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), { // Padronizado para BASE_URL_API_FARMACEUTICO()
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result) {
            RenderizarTabelaMedicamento(objDados.result);
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}

///--------------Suporte ao cadastro_medicamento


// Busca 1x os princípios ativos (grupo de domínio novo) e guarda em cache
async function CarregarComposicaoMedicamento() {

    const dadosEnviar = {
        endpoint: API_DETALHAR_COMPOSICAO_MEDICAMENTO
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        LISTA_PRINCIPIO_ATIVO = objDados.result;

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}


async function CarregarUnidadeMedidaConcentracaoMedicamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MEDIDA_CONCENTRACAO_MEDICAMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        LISTA_UNIDADE_CONCENTRACAO = objDados.result; // guarda a lista pra usar em cada linha de composição

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function DetalharUnidadeBaseEstoqueIdMedicamento() {

    console.log("oi")

    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_BASE_ESTOQUE_MEDICAMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_und_base_estoque_medicamento = objDados.result;

        const select_und_base_estoque_medicamento = document.getElementById("id_und_estoque_medicamento");
        select_und_base_estoque_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_und_base_estoque_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_und_base_estoque_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharAlterarUnidadeBaseEstoqueIdMedicamento(idUndBaseEstoque) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_BASE_ESTOQUE_MEDICAMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_und_base_estoque_medicamento = objDados.result;

        const select_und_base_estoque_medicamento = document.getElementById("alterar_id_und_estoque_medicamento");
        select_und_base_estoque_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_und_base_estoque_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (idUndBaseEstoque && item.id_dominio_item == idUndBaseEstoque) {
                opt.selected = true;
            }

            select_und_base_estoque_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function CarregarAlterarUnidadeMedidaMedicamento(idUndMedida) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MEDIDA_MEDICAMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_und_medida_medicamento = objDados.result;

        const select_und_medida_medicamento = document.getElementById("alterar_id_und_medida_concentracao");
        select_und_medida_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_und_medida_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (idUndMedida && item.id_dominio_item == idUndMedida) {
                opt.selected = true;
            }

            select_und_medida_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function CarregarTipoMedicamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_MEDICAMENTO,

        id_tipo_medicamento: ID_TIPO_MEDICAMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_tipo_medicamento = objDados.result;

        const select_medicamento = document.getElementById("id_tipo_medicamento");
        select_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoMedicamento(id_tipo_medicamento) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_MEDICAMENTO,

        id_tipo_medicamento: ID_TIPO_MEDICAMENTO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_tipo_medicamento = objDados.result;

        const select_medicamento = document.getElementById("alterar_id_tipo_medicamento");
        select_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_medicamento.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_medicamento && item.id_dominio_item == id_tipo_medicamento) {
                opt.selected = true;
            }

            select_medicamento.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarNivelControleMedicamento() {

    const dadosEnviar = {
        endpoint: API_DETALHAR_NIVEL_CONTROLE_MEDICAMENTO,

        id_nivel_controle_medicamento: ID_NIVEL_CONTROLE_MEDICAMENTO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_nivel_controle_medicamento = objDados.result;

        console.log(listar_nivel_controle_medicamento)

        const select_nivel_controle_medicamento = document.getElementById("id_nivel_controle_medicamento");
        select_nivel_controle_medicamento.innerHTML = "<option value=''>Selecione</option>";


        // Preenche o select e guarda a descrição como atributo
        listar_nivel_controle_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_nivel_controle_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarNivelControleMedicamento(id_nivel_controle_medicamento) {

    const dadosEnviar = {
        endpoint: API_DETALHAR_NIVEL_CONTROLE_MEDICAMENTO,

        id_nivel_controle_medicamento: ID_NIVEL_CONTROLE_MEDICAMENTO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_nivel_controle_medicamento = objDados.result;

        const select_nivel_controle_medicamento = document.getElementById("alterar_id_nivel_controle_medicamento");
        select_nivel_controle_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_nivel_controle_medicamento.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            /*
                        if (id_nivel_controle_medicamento && item.id_dominio_item == id_nivel_controle_medicamento) {
                            opt.selected = true;
                        }
            */
            select_nivel_controle_medicamento.appendChild(opt);

        });

        // Define o valor selecionado (já compara como string automaticamente)
        select_nivel_controle_medicamento.value = id_nivel_controle_medicamento ?? "";


    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function VerificarNomeMedicamento(form) {

    const campoInputNome = form === 'formAltMedicamento' ? "alterar_nome_medicamento" : "nome_medicamento";
    const campoBotao = form === 'formAltMedicamento' ? "btn_alterar_medicamento" : "btn_salvar_medicamento";

    const inputNome = document.getElementById(campoInputNome);
    const btnInventario = document.getElementById(campoBotao);

    const nomeDigitado = inputNome.value.trim();

    // Regra 1: menos de 3 caracteres -> bloqueia e avisa
    if (nomeDigitado.length < 3) {

        inputNome.classList.remove("is-valid");
        inputNome.classList.add("is-invalid");
        btnInventario.setAttribute("disabled", "true");

        Mensagem("O nome precisa ter mais de 3 caracteres.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_MEDICAMENTO,
        nome_medicamento: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const flagEncontrado = objDados.result.nome;

        validarNome(flagEncontrado, campoInputNome, campoBotao)

        console.log(flagEncontrado)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

//#endregion


//#region  CADASTRO RECEITA MEDICA

async function CadastrarReceitaMedica(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_RECEITA_MEDICA,

            tipo_receita_id_receita: PegarValor("tipo_id_receita_medica"),
            paciente_id_receita: PegarValor("paciente_id_receita_medica"),
            pessoa_medico_id_receita: PegarValor("medico_id_receita_medica"),
            data_emissao_receita: PegarValor("data_emissao_receita_medica"),
            data_vencimento_receita: PegarValor("data_vencimento_receita_medica"),
            num_notificacao_receita: PegarValor("num_notificacao_receita_medica"),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result == 1) {
                CarregarReceitaMedica();
                LimparCamposFormulario("form_receita_medica");
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function CarregarReceitaMedica() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_RECEITA_MEDICA,

        tipo_receita_id_receita: ID_TIPO_RECEITA_MEDICA
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status == "SUCESSO") {
            RenderizarTabelaReceitaMedica(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function AlterarReceitaMedica(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_RECEITA_MEDICA,

            alterar_tipo_receita_id_receita: PegarValor("alterar_tipo_id_receita_medica"),
            alterar_paciente_id_receita: PegarValor("alterar_paciente_id_receita_medica"),
            alterar_pessoa_medico_id_receita: PegarValor("alterar_medico_id_receita_medica"),
            alterar_data_emissao_receita: PegarValor("alterar_data_emissao_receita_medica"),
            alterar_data_vencimento_receita: PegarValor("alterar_data_vencimento_receita_medica"),
            alterar_num_notificacao_receita: PegarValor("alterar_num_notificacao_receita_medica"),

            id_receita_medica: PegarValor("id_alterar_receita_medica"),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result == 1) {
                FecharModal("alterar_receita_medica");
                CarregarReceitaMedica();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function ExcluirReceitaMedica() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_RECEITA_MEDICA,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_excluir_receita_medica: parseInt(document.getElementById("id_excluir_receita_medica").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            FecharModal("excluir_receita_medica");
            CarregarReceitaMedica();
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            if (objDados.result == -8) {
                Mensagem("Não é possível excluir este registro pois ele possui itens vinculados.", COR_MSG_ATENCAO);
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function FiltrarReceitaMedica() {
    let nomeReceitaMedica = document.getElementById("filtrar_receita_medica").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeReceitaMedica.trim() === "") {
        CarregarReceitaMedica();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeReceitaMedica.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_RECEITA_MEDICA,

        nome_paciente: PegarValor("filtrar_receita_medica"),
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result) {
            RenderizarTabelaReceitaMedica(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            //RenderizarTabelaMedicamento(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro

async function CarregarPacienteReceitaMedica() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_RECEITA_MEDICA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_paicente_receita_medica = objDados.result;

        const select_paciente_receita_medica = document.getElementById("paciente_id_receita_medica");
        select_paciente_receita_medica.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paicente_receita_medica.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            select_paciente_receita_medica.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarPacienteReceitaMedica(idPaciente) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_RECEITA_MEDICA,

        tipo_pessoa_id_pessoa: ITEM_PESSOA_TIPO_PACIENTE,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_paicente_receita_medica = objDados.result;

        const select_paciente_receita_medica = document.getElementById("alterar_paciente_id_receita_medica");
        select_paciente_receita_medica.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paicente_receita_medica.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            if (idPaciente && item.pessoa_id_paciente == idPaciente) {
                opt.selected = true
            };

            select_paciente_receita_medica.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function CarregarMedicoReceitaMedica() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MEDICO_RECEITA_MEDICA,

        pessoa_medico_id_receita: ITEM_PESSOA_TIPO_MEDICO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_medico_receita_medica = objDados.result;

        const select_medico_receita_medica = document.getElementById("medico_id_receita_medica");
        select_medico_receita_medica.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_medico_receita_medica.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_medico_receita_medica.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarMedicoReceitaMedica(idMedico) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MEDICO_RECEITA_MEDICA,

        pessoa_medico_id_receita: ITEM_PESSOA_TIPO_MEDICO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_medico_receita_medica = objDados.result;

        const select_medico_receita_medica = document.getElementById("alterar_medico_id_receita_medica");
        select_medico_receita_medica.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_medico_receita_medica.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            if (idMedico && item.id_pessoa == idMedico) {
                opt.selected = true
            };

            select_medico_receita_medica.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function CarregarTipoReceitaMedica() {

    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_RECEITA_MEDICA,

        tipo_receita_id_receita: ID_TIPO_RECEITA_MEDICA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_nivel_controle_medicamento = objDados.result;


        const select_nivel_controle_medicamento = document.getElementById("tipo_id_receita_medica");

        select_nivel_controle_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_nivel_controle_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            // Adiciona a observação em um atributo data no option
            if (item.descricao_dominio_item) {
                opt.setAttribute('data-descricao', item.descricao_dominio_item);
            }

            select_nivel_controle_medicamento.appendChild(opt);
        });

        // Evento de mudança
        select_nivel_controle_medicamento.addEventListener('change', function () {
            // Seleciona o textarea pelo ID
            const textareaDescricao = document.getElementById("desricao_tipo_id_receita_medica");

            const selectedOption = this.options[this.selectedIndex];
            const descricao = selectedOption.getAttribute('data-descricao');

            // textarea usa a propriedade .value, não innerText
            textareaDescricao.value = descricao ? descricao : "";
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoReceitaMedica(idTipo) {

    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_RECEITA_MEDICA,

        tipo_receita_id_receita: ID_TIPO_RECEITA_MEDICA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_nivel_controle_medicamento = objDados.result;


        const select_nivel_controle_medicamento = document.getElementById("alterar_tipo_id_receita_medica");

        select_nivel_controle_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_nivel_controle_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            // Adiciona a observação em um atributo data no option
            if (item.descricao_dominio_item) {
                opt.setAttribute('data-descricao', item.descricao_dominio_item);
            }

            if (idTipo && item.id_dominio_item == idTipo) {
                opt.selected = true
            };

            select_nivel_controle_medicamento.appendChild(opt);
        });

        // Evento de mudança
        select_nivel_controle_medicamento.addEventListener('change', function () {
            // Seleciona o textarea pelo ID
            const textareaDescricao = document.getElementById("alterar_descricao_tipo_id_receita_medica");

            const selectedOption = this.options[this.selectedIndex];
            const descricao = selectedOption.getAttribute('data-descricao');

            // textarea usa a propriedade .value, não innerText
            textareaDescricao.value = descricao ? descricao : "";
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

//#endregion


//#region APRAZAMENTO

async function CadastrarReceitaMedicaItem() {

    if (!ValidarFormularioAprazamento())
        return;

    if (parseInt($('#tipo_aprazamento_select').val()) === TIPO_APRAZ_SOS
        && !(HoraParaMinutos('#intervalo_minimo_horas') > 0)) {
        Mensagem('O intervalo mínimo deve ser maior que 00:00.', COR_MSG_ERRO);
        return false;
    }

    const tipo = parseInt($('#tipo_aprazamento_select').val());
    const inicio = $('#data_inicio_tratamento').val();
    const criterio_uso = (PegarValor('criterio_uso') === "") ? null : PegarValor('criterio_uso');
    const dose_ataque = (PegarValor("dose_ataque") === "") ? null : PegarValor("dose_ataque");
    //const hr_inicio_infusao = (PegarValor("dose_ataque") === "") ? null : PegarValor("dose_ataque");

    const dadosEnviar = {
        endpoint: API_CADASTRAR_RECEITA_ITEM_APRAZAMENTO,

        receita_id_receita_item: PegarValor("id_receita"),
        medicamento_id_receita_item: PegarValor("id_medicamento"),
        qtd_receita_item: PegarValor("dose_item"),

        data_inicio_tratamento_receita_item: inicio,
        data_fim_tratamento_receita_item: tipo === TIPO_APRAZ_DOSE_UNICA ? inicio : PegarValor('data_fim_tratamento'),
        intervalo_minuto_receita_item: emMinutos('#intervalo_horas'),
        primeira_hora_receita_item: PegarValor('primeira_hora'),

        //SOS/ACM
        intervalo_minimo_minuto_receita_item: HoraParaMinutos('#intervalo_minimo_horas'),
        qtd_maxima_dia_receita_item: PegarValor('qtd_maxima_dia'),
        criterio_uso_receita_item: criterio_uso,

        //VOLUME EM PERÍODO (o volume total é o qtd_receita_item)
        duracao_minuto_receita_item: emMinutos('#duracao_horas'),

        //IRREGULAR (lista de "HH:MM", ordenada; vazia nos demais tipos)
        horarios_irregulares_aprazamento: tipo === TIPO_APRAZ_HORARIO_IRREGULAR
            ? ColetarHorariosIrregulares()
            : [],

        tipo_aprazamento_id_aprazamento: tipo,
        dose_ataque_aprazamento: dose_ataque,
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        switch (parseInt(objDados.result)) {
            case 1:
                CarregarPlanosAprazamento();
                ResetarFormularioAprazamento();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
                break;

            case DOSE_SOMENTE_VOLUME_ML:
                Mensagem('Este tipo aceita apenas medicamentos com unidade de volume (mL).', COR_MSG_ATENCAO);
                break;

            case DATA_FINAL_INVALIDA:
                Mensagem('Data final não pode ser menor que o dia atual.', COR_MSG_ATENCAO);
                break;

            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
                break;
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }

}


async function CarregarPlanosAprazamento() {

    const dadosEnviar = {

        endpoint: API_CONSULTAR_RECEITA_ITEM,
        /*
         filtro_paciente_id: PegarValor('busca_paciente_id'),
         filtro_receita_id: PegarValor('busca_receita_num')
         */
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        console.log(objDados)
        RemoverLoad();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }

        const itens = objDados.result || [];
        $('#tbodyPlanosAprazamento').html(RenderizarPlanosAprazamento(itens));
        itens.forEach(i => $('#item_aprazamento_' + i.id_receita_item).data('item', i));

    } catch (e) {
        console.error('Erro ao carregar planos:', e);
        RemoverLoad();
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}


async function AtualizarInfoEstoqueAprazamento() {
    const idMedicamento = PegarValor('id_medicamento');
    const $box = $('#box_info_estoque');
    const $und = $('#unidade_dose_item');

    $box.hide().removeData();

    if (!idMedicamento) {
        $und.prop('disabled', true).html('<option value="">Selecione o medicamento...</option>');

        return;
    }

    const dadosEnviar = {
        endpoint: API_DETALHAR_ESTOQUE_APRAZAMENTO,
        id_medicamento: idMedicamento
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }

        const d = objDados.result;

        $('#info_saldo_total').text(formatarQtd(d.saldo_total) + ' ' + d.und_estoque_descricao);
        $('#info_total_lotes').text(d.total_lotes_ativos);
        $('#info_proximo_vencimento').text(d.proximo_vencimento ? formatarData(d.proximo_vencimento) : '-');

        $box.data({
            saldo: parseFloat(d.saldo_total) || 0,
            und: d.und_estoque_descricao,
            proxVenc: d.proximo_vencimento || ''
        }).show();


    } catch (e) {
        console.error('Erro ao buscar estoque do medicamento:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}


async function VerificarAlocacaoMedicamento() {

    // Só avança se ambos os campos estiverem selecionados
    if (!PegarValor('id_receita') || !PegarValor('id_medicamento')) return;

    const dadosEnviar = {

        endpoint: API_VERIFICAR_MEDICAMENTO_ALOCADO,

        receita_id_receita_item: PegarValor("id_receita"),
        medicamento_id_receita_item: PegarValor("id_medicamento")
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        //const lista_medicamentos = objDados.result;

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result === MEDICAMENTO_ALOCADO) {
            Mensagem("Este medicamento já foi adicionado a esta receita.", COR_MSG_ERRO);
            document.getElementById("id_remedio").value = ""; // Reseta o remédio selecionado
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function CarregarGradeAprazamento(idReceitaItem) {

    const dadosEnviar = {

        endpoint: API_LISTAR_GRADE_APRAZAMENTO,
        id_receita_item: idReceitaItem
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }

        const item = $('#item_aprazamento_' + idReceitaItem).data('item');
        const doses = objDados.result || [];

        $('#grade_item_aprazamento_' + idReceitaItem).html(RenderizarGradeAprazamento(item, doses));
        doses.forEach(d => $('#dose_aprazamento_' + d.id_aprazamento).data('dose', d));

    } catch (e) {
        console.error('Erro ao carregar grade:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}



async function CarregarVisualizarReceitaItem(btn) {
    // Pega o ID da dose direto do botão que foi clicado
    const idItem = $(btn).data('item');

    if (!idItem) {
        Mensagem('ID do receituário não encontrado.', COR_MSG_ERRO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VISUALIZAR_RECEITA_ITEM,
        id_receita_item: idItem // <-- Envia o ID da linha
    };

    console.log("resposta: " + dadosEnviar);

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(objDados.mensagem || MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }

        // AQUI você chama a sua fórmula que já existe para preencher a modal
        ModalVisualizarReceitaItem(objDados.result);

        // E depois abre a modal
        $('#id_da_sua_modal').modal('show');

    } catch (e) {
        console.error('Erro ao carregar visualização:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}



async function CarregarVisualizarAprazamento(btn) {
    // Pega o ID da dose direto do botão que foi clicado
    const idAprazamento = $(btn).data('aprazamento');

    if (!idAprazamento) {
        Mensagem('ID do aprazamento não encontrado.', COR_MSG_ERRO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VISUALIZAR_DOSE_APRAZAMENTO,
        id_aprazamento: idAprazamento // <-- Envia o ID da linha
    };

    console.log("resposta: " + dadosEnviar);

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(objDados.mensagem || MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }


        // AQUI você chama a sua fórmula que já existe para preencher a modal
        ModalVisualizarAprazamento(objDados.result);

        // E depois abre a modal
        $('#id_da_sua_modal').modal('show');

    } catch (e) {
        console.error('Erro ao carregar visualização:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}




async function SalvarAlterarReceitaItem() {
    const idItem = $('#alterar_id_receita_item').val();
    const tipo = parseInt($('#alterar_tipo_aprazamento_id_aprazamento').val(), 10);
    const erro = msg => $('#alterar_erro').text(msg).show();

    // "hh:mm" da tela -> minutos do banco. Aceita "8" como 08:00. Inválido -> NaN
    const hhmmParaMin = s => {
        const t = String(s || '').trim();
        const r = t.match(/^(\d{1,3}):([0-5]\d)$/);
        if (r) return parseInt(r[1], 10) * 60 + parseInt(r[2], 10);
        if (/^\d{1,2}$/.test(t)) return parseInt(t, 10) * 60;
        return NaN;
    };

    // serializeArray ignora campos disabled: os travados/ocultos não vão no envio
    const campos = Object.fromEntries(
        $('#form_alterar_receita_item').serializeArray()
            .filter(c => c.name.indexOf('[]') === -1)
            .map(c => [c.name, c.value])
    );

    // ---------- validações de tela (o back valida de novo) ----------
    const $dose = $('#alterar_qtd_receita_item');
    if (!$dose.prop('disabled') && !(parseFloat($dose.val()) > 0))
        return erro('Informe uma dose maior que zero.');

    const ini = $('#alterar_data_inicio_tratamento_receita_item');
    const fim = $('#alterar_data_fim_tratamento_receita_item');
    if (!ini.prop('disabled') && !fim.prop('disabled') && ini.val() && fim.val() && fim.val() < ini.val())
        return erro('A data de fim não pode ser anterior à data de início.');

    // Valida se a data de fim é menor que hoje
    if (!fim.prop('disabled') && fim.val()) {
        const dataFim = new Date(fim.val() + 'T00:00:00');
        const dataHoje = new Date();
        dataHoje.setHours(0, 0, 0, 0); // Zera as horas para comparar só o dia

        if (dataFim < dataHoje) {
            return erro('A data de fim não pode ser anterior à data de hoje. Se precisar encerrar o tratamento, exclua o plano.');
        }
    }

    // hh:mm da tela -> minutos
    for (const n of ['alterar_intervalo_minuto_receita_item',
        'alterar_intervalo_minimo_minuto_receita_item',
        'alterar_duracao_minuto_receita_item']) {
        if (campos[n] === undefined || campos[n] === '') continue;
        const m = hhmmParaMin(campos[n]);
        if (!Number.isFinite(m))
            return erro('Informe o tempo no formato hh:mm (minutos de 00 a 59).');
        campos[n] = m;
    }

    //----fim validação de tela-----//

    // campo visível (habilitado) e obrigatório: sem ele a grade não se forma direito
    if (!$('#alterar_intervalo_minuto_receita_item').prop('disabled') &&
        !(campos.alterar_intervalo_minuto_receita_item > 0))
        return erro('Informe o intervalo entre as doses.');

    if (!$('#alterar_duracao_minuto_receita_item').prop('disabled') &&
        !(campos.alterar_duracao_minuto_receita_item > 0))
        return erro('Informe a duração.');

    // horários irregulares (obrigatório quando tipo = irregular)
    let horariosIrregulares = [];
    if (tipo === TIPO_APRAZ_HORARIO_IRREGULAR) {
        const horarios = ColetarHorariosIrregularesAlterar();
        if (horarios.length === 0)
            return erro('Informe ao menos um horário para o aprazamento irregular.');
        horariosIrregulares = horarios;
    }

    // tipos sem data fim na tela: fim = início
    if ([TIPO_APRAZ_VOLUME_EM_PERIODO, TIPO_APRAZ_DOSE_UNICA].includes(tipo)) {
        campos.alterar_data_fim_tratamento_receita_item = campos.alterar_data_inicio_tratamento_receita_item;
    }

    $('#alterar_erro').hide();
    $('#alterar_btn_salvar').prop('disabled', true);

    const dadosEnviar = {
        endpoint: API_ALTERAR_RECEITA_MEDICA_ITEM_APRAZAMENTO,

        // obrigatórios
        id_receita_item: campos.id_receita_item,
        alterar_tipo_aprazamento_id_aprazamento: campos.alterar_tipo_aprazamento_id_aprazamento,

        // via ParamOuNulo
        alterar_qtd_receita_item: campos.alterar_qtd_receita_item ?? null,
        alterar_dose_ataque_aprazamento: campos.alterar_dose_ataque_aprazamento ?? null,
        alterar_data_inicio_tratamento_receita_item: campos.alterar_data_inicio_tratamento_receita_item ?? null,
        alterar_data_fim_tratamento_receita_item: campos.alterar_data_fim_tratamento_receita_item ?? null,
        alterar_primeira_hora_receita_item: campos.alterar_primeira_hora_receita_item ?? null,
        alterar_intervalo_minuto_receita_item: campos.alterar_intervalo_minuto_receita_item ?? null,
        alterar_duracao_minuto_receita_item: campos.alterar_duracao_minuto_receita_item ?? null,
        alterar_intervalo_minimo_minuto_receita_item: campos.alterar_intervalo_minimo_minuto_receita_item ?? null,
        alterar_qtd_maxima_dia_receita_item: campos.alterar_qtd_maxima_dia_receita_item ?? null,
        alterar_criterio_uso_receita_item: campos.alterar_criterio_uso_receita_item ?? null,

        // horários irregulares (só preenchido quando tipo = irregular)
        alterar_data_adm_irregular_aprazamento: horariosIrregulares,
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status !== "SUCESSO") {
            Mensagem(objDados.mensagem || MSG_ERRO_CALL_API, COR_MSG_ERRO);
            return;
        }

        Mensagem('Plano alterado com sucesso.', COR_MSG_SUCESSO);
        $('#alterar_receita_item').modal('hide');

        const estavaAberta = $('#detalhe_item_aprazamento_' + idItem).is(':visible');
        await CarregarPlanosAprazamento();
        if (estavaAberta) {
            const btnExpand = $('#item_aprazamento_' + idItem + ' .btn-expand')[0];
            await ToggleGradeAprazamento(btnExpand, idItem);
        }

    } catch (e) {
        console.error('Erro ao alterar plano:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#alterar_btn_salvar').prop('disabled', false);
    }
}



async function ConfirmarNaoAdministrar() {
    const motivo = PegarValor('recusa_motivo_id');
    const obs = String(PegarValor('recusa_observacao')).trim();

    $('#recusa_motivo_id, #recusa_observacao').removeClass('is-invalid');

    if (!motivo) {
        $('#recusa_motivo_id').addClass('is-invalid').focus();
        return;
    }
    if (motivo == OUTRO_MOTIVO_NAO_ADMINISTRACAO && !obs) {
        $('#recusa_observacao').addClass('is-invalid').focus();
        return;
    }

    const idReceitaItem = PegarValor('recusa_id_receita_item');
    $('#recusa_btn_confirmar').prop('disabled', true);

    const dadosEnviar = {

        endpoint: API_CONFIRMAR_NAO_ADM_APRAZAMENTO,

        recusa_id_aprazamento: PegarValor('recusa_id_aprazamento'),
        recusa_motivo_id: motivo,
        recusa_observacao: obs
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        switch (parseInt(objDados.result)) {
            case 1:
                $('#recusa_aprazamento').modal('hide');
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            case DOSE_INESISTENTE_OU_BAIXADA:
                $('#recusa_aprazamento').modal('hide');
                Mensagem('Esta dose já foi resolvida ou não foi encontrada.', COR_MSG_ATENCAO);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            case DADOS_INVALIDOS:
                Mensagem('Dados inválidos.', COR_MSG_ATENCAO);
                break;
            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        }
    } catch (e) {
        console.error('Erro ao registrar a não administração:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#recusa_btn_confirmar').prop('disabled', false);
    }
}


async function ConfirmarEstorno() {
    const motivo = PegarValor('estorno_motivo_id');
    const obs = String(PegarValor('estorno_observacao')).trim();

    $('#estorno_motivo_id').removeClass('is-invalid');

    if (!motivo) {
        $('#estorno_motivo_id').addClass('is-invalid').focus();
        return;
    }

    const idReceitaItem = PegarValor('estorno_id_receita_item');
    $('#estorno_btn_confirmar').prop('disabled', true);

    const dadosEnviar = {
        endpoint: API_CONFIRMAR_ESTORNO_APRAZAMENTO, // Crie essa constante
        id_aprazamento: PegarValor('estorno_id_aprazamento'),
        motivo_estorno_id: motivo,
        obs_geral: obs
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        // A sua API vai retornar 1 (sucesso), -3 (inexistente) ou -1 (erro)
        switch (parseInt(objDados.result)) {
            case 1:
                $('#estorno_aprazamento').modal('hide');
                Mensagem('Estorno realizado com sucesso!', COR_MSG_SUCESSO);
                await CarregarPlanosAprazamento(idReceitaItem);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            case -3:
                $('#estorno_aprazamento').modal('hide');
                Mensagem('Esta dose não foi encontrada ou já foi estornada.', COR_MSG_ATENCAO);
                await CarregarPlanosAprazamento(idReceitaItem);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        }
    } catch (e) {
        console.error('Erro ao estornar:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#estorno_btn_confirmar').prop('disabled', false);
    }
}


async function ConfirmarSuspensaoReceitaItem() {
    const idReceitaItem = PegarValor('suspender_id_receita_item');
    const motivoId = PegarValor('suspender_motivo_id'); // Agora é o ID
    const obs = String(PegarValor('suspender_observacao')).trim(); // Texto extra

    $('#suspender_motivo_id').removeClass('is-invalid');

    if (!motivoId) {
        $('#suspender_motivo_id').addClass('is-invalid').focus();
        return;
    }

    $('#suspender_btn_confirmar').prop('disabled', true);

    const dadosEnviar = {
        endpoint: API_CONFIRMAR_SUSPENSAO_RECEITA_ITEM,

        id_receita_item: idReceitaItem,
        motivo_suspensao_id: motivoId,
        observacao: obs
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        console.log('Retorno da API:', objDados);

        // O seu backend retorna 1 para sucesso, -3 para item inexistente/já suspenso, etc.
        switch (parseInt(objDados.result)) {
            case 1:
                $('#suspender_receita_item').modal('hide');
                Mensagem('Tratamento suspenso com sucesso!', COR_MSG_SUCESSO);
                await CarregarPlanosAprazamento(idReceitaItem);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            case DOSE_INESISTENTE_OU_BAIXADA:
                $('#suspender_receita_item').modal('hide');
                Mensagem('Este tratamento não foi encontrado ou já está suspenso.', COR_MSG_ATENCAO);
                await CarregarPlanosAprazamento(idReceitaItem);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        }
    } catch (e) {
        console.error('Erro ao suspender o tratamento:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#suspender_btn_confirmar').prop('disabled', false);
    }
}



async function ConfirmarExclusaoReceitaItem() {

    const idReceitaItem = PegarValor('excluir_id_receita_item');

    $('#excluir_btn_confirmar').prop('disabled', true);

    const dadosEnviar = {
        endpoint: API_EXCLUIR_RECEITA_MEDICA_ITEM_APRAZAMENTO,

        id_receita_item: idReceitaItem
    };

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        // Respostas esperadas da Model: 1 (Sucesso), -3 (Inexistente), -4 (Possui Administração)
        switch (parseInt(objDados.result)) {
            case 1:
                $('#excluir_receita_item').modal('hide');
                Mensagem('Item excluído com sucesso!', COR_MSG_SUCESSO);
                CarregarPlanosAprazamento();
                break;
            case -3:
                $('#excluir_receita_item').modal('hide');
                Mensagem('Item não encontrado.', COR_MSG_ATENCAO);
                CarregarPlanosAprazamento();
                break;
            case -4:
                $('#excluir_receita_item').modal('hide');
                Mensagem('Ação bloqueada: este item já possui administrações registradas.', COR_MSG_ERRO);
                CarregarPlanosAprazamento(); // Recarrega para sumir o botão de excluir
                break;
            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        }

    } catch (e) {
        console.error('Erro ao excluir o item:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#excluir_btn_confirmar').prop('disabled', false);
    }
}



//------- apoio ao cadastro

async function AlocarReceitaAtiva() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_RECEITA_MEDICA
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_receita_medica_ativa = objDados.result;

        console.log(listar_receita_medica_ativa)

        const select_receita_medica_ativa = document.getElementById("id_receita");
        select_receita_medica_ativa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_receita_medica_ativa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_receita;
            opt.text = "num. receita: " + item.num_notificacao_receita + " - " + "Paciente: " + item.nome_paciente;

            select_receita_medica_ativa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharTipoApazamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_APRAZAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO')
            throw new Error(objDados.message);

        PreencherTiposAprazamento(objDados.result)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


//---apoio a preenchimento de modais
async function DetalharJustificativaBaixaForaHorarioApazamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log('justificativas:', objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO')
            throw new Error(objDados.message);

        PreencherJustificativasBaixa(objDados.result)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function DetalharMotivoNaoAdmApazamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MOTIVO_NAO_ADM_APRAZAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log('justificativas:', objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO')
            throw new Error(objDados.message);

        PreencherMotivosNaoAdministracao(objDados.result)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharMotivoEstornoAprazamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MOTIVO_ESTORNO_APRAZAMENTO
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO') throw new Error(objDados.message);

        PreencherMotivosEstorno(objDados.result);

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function DetalharMotivoSuspensaoAprazamento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MOTIVO_SUSPENSAO_APRAZAMENTO
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO') throw new Error(objDados.message);

        PreencherMotivosSuspensao(objDados.result);

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


//-------

async function AbrirModalMedicamento() {
    const dadosEnviar = {
        endpoint: API_LISTAR_MEDICAMENTO_NAO_VENCIDO
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista = Array.isArray(objDados.result) ? objDados.result : [];

        RenderizarTabelaMedicamentosAprazamento(lista);
        PreencherFiltroPacienteModal(lista);

        document.getElementById("filtro_med_texto").value = "";
        document.getElementById("filtro_med_paciente").value = "";
        document.getElementById("filtro_med_vencimento").value = "0";

        const $modal = $('#selecionar_medicamento_aprazamento');
        if (!$modal.length) {
            console.error('Modal #selecionar_medicamento_aprazamento não encontrada');
            return;
        }
        $modal.one('shown.bs.modal', () => {
            document.getElementById("filtro_med_texto").focus();
        });
        $modal.modal('show');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function ConfirmarBaixaAprazamento() {

    if (!ValidarBaixaAprazamento()) return;

    const qtd = parseFloat(PegarValor('baixa_qtd_administrada')) || 0;
    if (qtd <= 0) {
        Mensagem('Informe a quantidade administrada.', COR_MSG_ATENCAO);
        return;
    }

    const idReceitaItem = PegarValor('baixa_id_receita_item');
    $('#baixa_btn_confirmar').prop('disabled', true);   // evita registro duplicado por duplo clique

    // Fora da tolerância de horário: a justificativa é obrigatória
    const exigeJustificativa = $('#baixa_div_justificativa').is(':visible');
    const justificativa = PegarValor('baixa_justificativa_id');

    if (exigeJustificativa && !justificativa) {
        Mensagem('Selecione a justificativa da administração fora do horário previsto.', COR_MSG_ATENCAO);
        $('#baixa_justificativa_id').focus();
        return;
    }

    // "Outro" exige a observação preenchida
    if (exigeJustificativa && justificativa == JUSTIFICATIVA_OUTRO
        && !String(PegarValor('baixa_observacao')).trim()) {
        Mensagem('Descreva o motivo na observação.', COR_MSG_ATENCAO);
        $('#baixa_observacao').focus();
        return;
    }

    const dadosEnviar = {
        endpoint: API_BAIXA_APRAZAMENTO,

        baixa_id_aprazamento: PegarValor('baixa_id_aprazamento'),
        baixa_id_receita_item: idReceitaItem,
        baixa_qtd_administrada: qtd,
        baixa_observacao: PegarValor('baixa_observacao'),
        baixa_cascatear: $('#baixa_cascata').is(':checked'),
        baixa_justificativa_id: exigeJustificativa ? justificativa : '',
    };

    console.log(dadosEnviar);

    try {
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        //console.log('baixa:', objDados.result, typeof objDados.result, '| const:', ESTOQUE_INSUFICIENTE);

        switch (parseInt(objDados.result)) {
            case 1:
                $('#baixa_aprazamento').modal('hide');
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
                await CarregarPlanosAprazamento(idReceitaItem);
                await CarregarGradeAprazamento(idReceitaItem);
                break;

            case ESTOQUE_INSUFICIENTE:
                Mensagem('Estoque utilizável insuficiente para esta quantidade.', COR_MSG_ATENCAO);
                break;
            case DOSE_INESISTENTE_OU_BAIXADA:
                Mensagem('Esta dose já foi administrada ou não foi encontrada.', COR_MSG_ATENCAO);
                break;
            case VOLUME_EXCEDE_PRESCRICAO:
                Mensagem('O volume informado ultrapassa o restante da prescrição.', COR_MSG_ATENCAO);
                break;
            case DOSE_INESISTENTE_OU_BAIXADA:
                $('#baixa_aprazamento').modal('hide');
                Mensagem('Esta dose já foi administrada ou não foi encontrada.', COR_MSG_ATENCAO);
                await CarregarGradeAprazamento(idReceitaItem);
                break;
            case DADOS_INVALIDOS:
                Mensagem('Dados inválidos para a baixa.', COR_MSG_ATENCAO);
                break;
            case ITEM_FORA_DO_PERIODO:
                $('#baixa_aprazamento').modal('hide');
                Mensagem('Este item está fora do período de tratamento.', COR_MSG_ATENCAO);
                break;
            case SOS_INTERVALO_MINIMO:
                $('#baixa_aprazamento').modal('hide');
                Mensagem('Ainda não passou o intervalo mínimo desde a última dose.', COR_MSG_ATENCAO);
                break;
            case SOS_LIMITE_24H:
                $('#baixa_aprazamento').modal('hide');
                Mensagem('Limite de doses nas últimas 24 horas atingido.', COR_MSG_ATENCAO);
                break;
            case JUSTIFICATIVA_BAIXA_OBRIGATORIA:
                Mensagem('Administração fora do horário: selecione a justificativa.', COR_MSG_ATENCAO);
                break;

            case DOSE_ANTERIOR_PENDENTE:
                Mensagem('Existe uma dose anterior ainda pendente. Baixe-a primeiro.', COR_MSG_ATENCAO);
                break;

            default:
                Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        }

    } catch (e) {
        console.error('Erro ao registrar administração:', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    } finally {
        $('#baixa_btn_confirmar').prop('disabled', false);   // a modal reavalia o estado ao abrir
    }
}

//#endregion




//#region ENTRADA_MEDICAMENTO

async function InserirEntradaMedicamento(formID) {

    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_ENTRADA_MEDICAMENTO,

            medicamento_id_estoque_medicamento: PegarValor("id_medicamento"),
            lote_identificacao_estoque_medicamento: PegarValor("lote_identificacao_medicamento").trim(),
            origem_mov_medicamento_id_estoque_medicamento: PegarValor("tipo_movimentacao_id_medicamento"),
            qtd_embalagem_estoque_medicamento: PegarValor("qtd_embalagem_medicamento"),
            und_por_embalagem_estoque_medicamento: PegarValor("und_por_embalagem_medicamento"),

            data_fabricacao_estoque_medicamento: PegarValor("data_fabricacao_medicamento"),
            data_vencimento_estoque_medicamento: PegarValor("data_vencimento_medicamento"),

            // opcionais (vazio vira null no PHP)
            mov_financeira_id_estoque_medicamento: PegarValor("id_movimentacao_financeira_medicamento"),
            paciente_id_estoque_medicamento: PegarValor("id_paciente_medicamento"),
            valor_total_estimado_medicamento: parseInt(transformarEmInteiro(PegarValor("valor_total_estimado_medicamento")))
        };

        console.log('CadastrarEntradaMedicamento chamada')

        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result == 1) {
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
                CarregarEstoqueMedicamento()
                LimparCamposFormulario("formEntradaEstoque");
                tratarTipoEntrada();                 // esconde de novo os campos dinâmicos (vínculo, valor, paciente)
                await CarregarEstoqueMedicamento();  // recarrega a tabela

            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
};


async function AlterarEntradaMedicamento(formID) {
    if (NotificarCampos(formID)) {

        // O que você ainda precisa pegar do HTML:
        const idLote = PegarValor('alterar_id_estoque_medicamento');
        const lote = PegarValor('alterar_lote_identificacao_medicamento');
        const dataFab = PegarValor('alterar_data_fabricacao_medicamento');
        const dataVenc = PegarValor('alterar_data_vencimento_medicamento');

        // Campos dinâmicos (que podem estar ocultos)
        const idMovFin = $('#alterar_box_mov_financeira').is(':visible') ? PegarValor('alterar_id_movimentacao_financeira_medicamento') : null;
        const idPaciente = $('#alterar_box_paciente').is(':visible') ? PegarValor('alterar_id_paciente_medicamento') : null;
        const valorFin = $('#alterar_box_valor_patrimonial').is(':visible') ? PegarValor('alterar_valor_total_estimado_medicamento') : null;

        // Removeu as variáveis de quantidade daqui!
        // const qtdEmb = PegarValor('alterar_qtd_embalagem_medicamento'); // <-- ISSO QUEBRAVA

        const dadosEnviar = {
            endpoint: API_ALTERAR_ENTRADA_MEDICAMENTO, // ou o nome da sua const

            id_estoque_medicamento: idLote,
            lote_identificacao_medicamento: lote,
            data_fabricacao_medicamento: dataFab,
            data_vencimento_medicamento: dataVenc,
            id_movimentacao_financeira_medicamento: idMovFin,
            id_paciente_medicamento: idPaciente,
            valor_total_estimado_medicamento: valorFin

            // Não precisa enviar quantidade!
        };



        try {
            Load();
            const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            switch (objDados.result) {
                case 1:
                    Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
                    FecharModal("alterar_entrada_medicamento")
                    LimparCamposFormulario("alterar_formEntradaMedicamento");
                    tratarTipoEntrada();                 // esconde de novo os campos dinâmicos (vínculo, valor, paciente)
                    await CarregarEstoqueMedicamento();  // recarrega a tabela
                    break;

                case ENTRADA_PRODUTO_VENCIDO:
                    Mensagem('Não é permitido alteração de entrada para produto vencido.', COR_MSG_ATENCAO);
                    break;

                default:
                    break;
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}


//1° nivel
async function CarregarEstoqueMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_ESTOQUE_MEDICAMENTO
    };

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        // ALTERAÇÃO AQUI: Passar apenas o array 'result'
        if (objDados.status === "SUCESSO") {
            RenderizarMedicamentos(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }
}

//2° nivel
async function CarregarLoteMedicamento(elementoCollapse) {
    const dadosEnviar = {

        endpoint: API_CARREGAR_LOTE_MEDICAMENTO,

        medicamento_id_estoque_medicamento: elementoCollapse.dataset.idMedicamento // confirme a chave
    };


    const und = elementoCollapse.dataset.und;

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status === "SUCESSO") {
            elementoCollapse.innerHTML = RenderizarLoteMedicamento(objDados.result, und);
            elementoCollapse.dataset.carregado = "true"; // só marca se deu certo
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function ExcluirEntradaMedicamento() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_ENTRADA_MEDICAMENTO,
        excluir_id_entrada_medicamento: PegarValor("excluir_id_estoque_medicamento")
    };

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        switch (parseInt(objDados.result)) {
            case 1:
                $('#excluir_lote_entrada_medicamento').modal('hide');
                Mensagem('Lote excluído com sucesso.', COR_MSG_SUCESSO); // confira se a constante existe
                CarregarEstoqueMedicamento();
                break;

            case -2:
                Mensagem('Este lote já teve consumo e não pode ser excluído.', COR_MSG_ATENCAO);
                break;

            default:
                Mensagem('Lote não encontrado ou já excluído.', COR_MSG_ERRO);
        }
    } catch (e) {
        console.error('Erro ao excluir lote:', e);
        RemoverLoad();
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
    }
}


// Envia o formulário de ajuste para o Back-end
async function SalvarAjusteLote(formID) {
    const idLote = $('#ajuste_id_lote').val();
    const tipo = $('#ajuste_tipo_movimentacao').val();
    const qtd = $('#ajuste_qtd').val();
    const justificativa = $('#ajuste_justificativa_id').val();
    const obs = $('#ajuste_obs').val();

    // 1. Limpa validações anteriores
    $('#ajuste_justificativa_id').removeClass('is-invalid');
    $('#ajuste_tipo_movimentacao').removeClass('is-invalid');

    // 2. Validação da Justificativa
    if (!justificativa || justificativa === "") {
        $('#ajuste_justificativa_id').addClass('is-invalid'); // Pinta de vermelho
        Mensagem("Selecione a justificativa para este ajuste.", COR_MSG_ATENCAO);
        return; // Para a execução aqui
    }

    // 3. Validação dos outros campos genéricos (Tipo, Quantidade)
    // Se o NotificarCampos falhar nos outros campos, ele para aqui.
    if (!NotificarCamposAsync(formID)) {
        return;
    }

    // 4. Validação de segurança da quantidade (maior que zero)
    if (!qtd || qtd <= 0) {
        Mensagem("Informe uma quantidade válida maior que zero.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_AJUSTAR_SALDO_LOTE,

        id_estoque_medicamento: idLote,
        tipo_movimentacao: tipo,
        qtd_ajuste: qtd,
        justificativa_ajuste: justificativa,
        obs_ajuste: obs
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }
        if (objDados.status != 'SUCESSO') throw new Error(objDados.message);

        Mensagem("Ajuste realizado com sucesso!", COR_MSG_SUCESSO);
        $('#modalAjustarLote').modal('hide');

        CarregarEstoqueMedicamento(); // Recarrega a tabela

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}





//---------apoio ao cadastro entrada_medicamento



// ===== 1. Abre a modal: busca na API, monta selects e tabela =====
async function DetatalharMedicamentoEntradaMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_SELECT_MEDICAMENTO
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista = Array.isArray(objDados.result) ? objDados.result : [];

        PopularSelectsModalMedicamento(lista);
        RenderizarTabelaModalMedicamento(lista);

        document.getElementById("filtro_nome_modal").value = "";

        // foca no campo de nome quando a modal terminar de abrir
        $('#pesquisa_medicamento').one('shown.bs.modal', () => {
            document.getElementById("filtro_nome_modal").focus();
        });
        $('#pesquisa_medicamento').modal('show');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function DetalharTipoEntradaMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_SELECT_TIPO_ENTRADA_MEDICAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_tipo_entrada_medicamento = objDados.result;

        const select_tipo_entrada_medicamento = document.getElementById("tipo_movimentacao_id_medicamento");
        select_tipo_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_entrada_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharAlterarTipoEntradaMedicamento(IdTipoEntradamedicamento) {
    const dadosEnviar = {
        endpoint: API_CARREGAR_SELECT_TIPO_ENTRADA_MEDICAMENTO
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const select_tipo_entrada_medicamento = document.getElementById("alterar_tipo_movimentacao_id_medicamento");
        select_tipo_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        objDados.result.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (IdTipoEntradamedicamento && item.id_dominio_item == IdTipoEntradamedicamento) {
                opt.selected = true;
            }
            select_tipo_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function DetalharMovFinanceiraEntradaMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_SELECT_MOV_FINANCEIRA
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_mov_fin_entrada_medicamento = objDados.result;

        const select_mov_fin_entrada_medicamento = document.getElementById("id_movimentacao_financeira_medicamento");
        select_mov_fin_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_mov_fin_entrada_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_mov_financeira;
            opt.text = item.label_select;

            select_mov_fin_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharAlterarMovFinanceiraEntradaMedicamento(idMovFin) {
    const dadosEnviar = {
        endpoint: API_CARREGAR_SELECT_MOV_FINANCEIRA
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_mov_fin_entrada_medicamento = objDados.result;

        const select_mov_fin_entrada_medicamento = document.getElementById("alterar_id_movimentacao_financeira_medicamento");
        select_mov_fin_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_mov_fin_entrada_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_mov_financeira;
            opt.text = item.label_select;

            if (idMovFin && item.id_mov_financeira == idMovFin) {
                opt.selected = true
            };

            select_mov_fin_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharPacienteEntradaMedicamento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_PACIENTE_ENTRADA_MEDICAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_paciente_entrada_medicamento = objDados.result;

        const select_paciente_entrada_medicamento = document.getElementById("id_paciente_medicamento");
        select_paciente_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente_entrada_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            select_paciente_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function DetalharAlterarPacienteEntradaMedicamento(idPacienteEntradamedicamento) {
    const dadosEnviar = {
        endpoint: API_CARREGAR_PACIENTE_ENTRADA_MEDICAMENTO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_paciente_entrada_medicamento = objDados.result;

        const select_paciente_entrada_medicamento = document.getElementById("alterar_id_paciente_medicamento");
        select_paciente_entrada_medicamento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente_entrada_medicamento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            if (idPacienteEntradamedicamento && item.pessoa_id_paciente == idPacienteEntradamedicamento) {
                opt.selected = true
            };

            select_paciente_entrada_medicamento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


// Carrega as justificativas dinamicamente usando as APIs que você criou
async function CarregarJustificativasAjuste(tipoMovimentacao) {

    const selectJustificativa = document.getElementById('ajuste_justificativa_id');
    selectJustificativa.innerHTML = '<option value="">Carregando...</option>';

    if (!tipoMovimentacao) {
        selectJustificativa.innerHTML = '<option value="">Selecione o tipo primeiro...</option>';
        return;
    }

    // Define qual API chamar baseada no tipo (150 = Entrada, 231 = Saída)
    const endpoint = (tipoMovimentacao == AJUSTE_ENTRADA)
        ? API_CARREGAR_JUSTIFICATIVA_AJUSTE_ENTRADA
        : API_CARREGAR_JUSTIFICATIVA_AJUSTE_SAIDA;

    const dadosEnviar = {
        endpoint: endpoint
    };

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status != 'SUCESSO')
            throw new Error(objDados.message);

        PreencherJustificativasAjuste(objDados.result);

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }
}


//#endregion ENTRADA_MEDICAMENTO
