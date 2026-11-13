
//#region CONTA_BANCARIA
// -----cadastro CONTA_BANCARIA

async function CadastrarContaBancaria(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_CONTA_BANCARIA,

            nome_conta: PegarValor("nome_conta"),
            id_status_conta: PegarValor("status_conta_bancaria"),
            id_tipo_conta: PegarValor("tipo_conta_bancaria"),
            saldo_inicial_conta: transformarEmInteiro(PegarValor("saldo_inicial_conta")),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                CarregarContaBancaria();
                LimparCamposFormulario("formConta");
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

async function CarregarContaBancaria() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_CONTA_BANCARIA,

        tipo_conta: ITEM_TIPO_CONTA,
        status_conta: ITEM_STATUS_CONTA

    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaContaBancaria(objDados.result);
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

async function AlterarContaBancaria(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_CONTA_BANCARIA,

            nome_conta: PegarValor("alterar_nome_conta"),
            id_status_conta: PegarValor("alterar_status_conta_bancaria"),
            id_tipo_conta: PegarValor("alterar_tipo_conta_bancaria"),
            saldo_inicial_conta: transformarEmInteiro(PegarValor("alterar_saldo_inicial_conta")),
            id_conta: PegarValor("id_alterar_conta_bancaria")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                FecharModal("alterar_conta_bancaria");
                CarregarContaBancaria();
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

async function ExcluirContaBancaria() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_CONTA_BANCARIA,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_conta: parseInt(document.getElementById("id_excluir_conta_bancaria").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            FecharModal("excluir_conta_bancaria");
            CarregarContaBancaria();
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

async function FiltrarContaBancaria() {
    let nomeContaBancaria = document.getElementById("filtrar_conta").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeContaBancaria.trim() === "") {
        CarregarContaBancaria();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeContaBancaria.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_CONTA_BANCARIA,

        nome_conta: PegarValor("filtrar_conta")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaContaBancaria(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaContaBancaria(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro CONTA_BANCARIA

async function VerificarNomeContaBancaria(form) {

    const campoInputNome = form === 'formAltContaBancaria' ? "alterar_nome_conta" : "nome_conta";
    const tipoConta = form === 'formAltContaBancaria' ? PegarValor("alterar_tipo_conta_bancaria") : PegarValor("tipo_conta_bancaria");
    const campoBotao = form === 'formAltContaBancaria' ? "btn_alterar_conta_bancaria" : "btn_salvar_conta_bancaria";

    const inputNome = document.getElementById(campoInputNome);
    const btnCentroCustos = document.getElementById(campoBotao);

    const nomeDigitado = inputNome.value.trim();
    //const tipoConta = PegarValor("tipo_conta_bancaria");


    // Se qualquer um dos campos estiver vazio, interrompe silenciosamente sem marcar erro na tela
    if (!nomeDigitado || !tipoConta) {
        return;
    }

    // Regra 1: menos de 3 caracteres -> bloqueia e avisa
    if (nomeDigitado.length < 3) {

        inputNome.classList.remove("is-valid");
        inputNome.classList.add("is-invalid");
        btnCentroCustos.setAttribute("disabled", "true");

        Mensagem("O nome precisa ter mais de 3 caracteres.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_CONTA_BANCARIA,
        nome_conta_bancaria: nomeDigitado,
        tipo_conta_bancaria: tipoConta,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarTipoContaBancaria() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CONTA_BANCARIA,

        id_tipo_conta: ID_GRUPO_FINANCEIRO_TIPO_CONTA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById("tipo_conta_bancaria");
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoContaBancaria(id_tipo_conta_bancaria) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CONTA_BANCARIA,

        id_tipo_conta: ID_GRUPO_FINANCEIRO_TIPO_CONTA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById("alterar_tipo_conta_bancaria");
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_conta_bancaria && item.id_dominio_item == id_tipo_conta_bancaria) {
                opt.selected = true;
            }

            select_conta_bancaria.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarStatusContaBancaria() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CONTA_BANCARIA,

        id_status_conta: ID_GRUPO_FINANCEIRO_STATUS_CONTA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_conta_bancaria = objDados.result;

        const select_status_conta_bancaria = document.getElementById("status_conta_bancaria");
        select_status_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_status_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarStatusContaBancaria(id_status_conta_bancaria) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CONTA_BANCARIA,

        id_status_conta: ID_GRUPO_FINANCEIRO_STATUS_CONTA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_conta_bancaria = objDados.result;

        const select_status_conta_bancaria = document.getElementById("alterar_status_conta_bancaria");
        select_status_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_status_conta_bancaria && item.id_dominio_item == id_status_conta_bancaria) {
                opt.selected = true;
            }

            select_status_conta_bancaria.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

//#endregion


//#region CENTRO_CUSTOS
// -----cadastro CENTRO_CUSTOS

async function CadastrarCentroCustos(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_CENTRO_CUSTOS,

            nome_centro_custos: PegarValor("nome_centro_custos"),
            pessoa_id_centro_custos: PegarValor("pessoa_id_centro_custos"),
            tipo_id_centro_custos: PegarValor("tipo_id_centro_custos"),
            status_id_centro_custos: PegarValor("status_id_centro_custos")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                CarregarCentroCustos();
                LimparCamposFormulario("formCentroCustos");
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

async function CarregarCentroCustos() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_CENTRO_CUSTOS,

        tipo_id_centro_custos: ITEM_TIPO_CENTRO_CUSTOS,
        status_id_centro_custos: ITEM_STATUS_CENTRO_CUSTOS

    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCentroCustos(objDados.result);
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

async function AlterarCentroCustos(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_CENTRO_CUSTOS,

            nome_centro_custos: PegarValor("alterar_nome_centro_custos"),
            pessoa_id_centro_custos: PegarValor("alterar_pessoa_id_centro_custos"),
            tipo_id_centro_custos: PegarValor("alterar_tipo_id_centro_custos"),
            status_id_centro_custos: PegarValor("alterar_status_id_centro_custos"),

            id_centro_custos: PegarValor("id_alterar_centro_custos")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                FecharModal("alterar_centro_custos");
                CarregarCentroCustos();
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

async function ExcluirCentroCustos() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_CENTRO_CUSTOS,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_centro_custos: parseInt(document.getElementById("id_excluir_centro_custos").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            FecharModal("excluir_centro_custos");
            CarregarCentroCustos();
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

async function FiltrarCentroCustos() {
    let nomeCentroCustos = document.getElementById("filtrar_centro_custos").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeCentroCustos.trim() === "") {
        CarregarCentroCustos();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeCentroCustos.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_CENTRO_CUSTOS,

        nome_centro_custos: PegarValor("filtrar_centro_custos")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCentroCustos(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaCentroCustos(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro CENTRO_CUSTOS


async function VerificarNomeCentroCustos(form) {

    const campoInputNome = form === 'formAltCentroCustos' ? "alterar_nome_centro_custos" : "nome_centro_custos";
    const campoBotao = form === 'formAltCentroCustos' ? "btn_alterar_centro_custos" : "btn_salvar_centro_custos";

    const inputNome = document.getElementById(campoInputNome);
    const btnCentroCustos = document.getElementById(campoBotao);

    const nomeDigitado = inputNome.value.trim();

    // Regra 1: menos de 3 caracteres -> bloqueia e avisa
    if (nomeDigitado.length < 3) {
        inputNome.classList.remove("is-valid");
        inputNome.classList.add("is-invalid");
        btnCentroCustos.setAttribute("disabled", "true");

        Mensagem("O nome precisa ter mais de 3 caracteres.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_CENTRO_CUSTOS,
        nome_centro_custos: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarPessoaCentroCustos() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_CENTRO_CUSTOS,

        id_pessoa_centro_custos: ITEM_PESSOA_CENTRO_CUSTOS,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_pessoa_centro_custos = objDados.result;

        const select_pessoa_centro_custos = document.getElementById("pessoa_id_centro_custos");
        select_pessoa_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_pessoa_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_pessoa_centro_custos.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarPessoaCentroCustos(id_pessoa_centro_custos) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_CENTRO_CUSTOS,

        id_pessoa_centro_custos: ITEM_PESSOA_CENTRO_CUSTOS,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_pessoa_centro_custos = objDados.result;

        const select_pessoa_centro_custos = document.getElementById("alterar_pessoa_id_centro_custos");
        select_pessoa_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_pessoa_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            if (id_pessoa_centro_custos && item.id_pessoa == id_pessoa_centro_custos) {
                opt.selected = true;
            }

            select_pessoa_centro_custos.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarTipoCentroCustos() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CENTRO_CUSTOS,

        tipo_id_centro_custos: ITEM_TIPO_CENTRO_CUSTOS,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_centro_custos = objDados.result;

        const select_tipo_centro_custos = document.getElementById("tipo_id_centro_custos");
        select_tipo_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_centro_custos.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoCentroCustos(id_tipo_centro_custos) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CENTRO_CUSTOS,

        tipo_id_centro_custos: ITEM_TIPO_CENTRO_CUSTOS,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_centro_custos = objDados.result;

        const select_tipo_centro_custos = document.getElementById("alterar_tipo_id_centro_custos");
        select_tipo_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_centro_custos.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_centro_custos && item.id_dominio_item == id_tipo_centro_custos) {
                opt.selected = true;
            }

            select_tipo_centro_custos.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarStatusCentroCustos() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CENTRO_CUSTOS,

        status_id_centro_custos: ITEM_STATUS_CENTRO_CUSTOS,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_centro_custos = objDados.result;

        const select_status_centro_custos = document.getElementById("status_id_centro_custos");
        select_status_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_status_centro_custos.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarStatusCentroCustos(id_status_centro_custos) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CENTRO_CUSTOS,

        status_id_centro_custos: ITEM_STATUS_CENTRO_CUSTOS,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_centro_custos = objDados.result;

        const select_status_centro_custos = document.getElementById("alterar_status_id_centro_custos");
        select_status_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_centro_custos.forEach((item) => {

            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_status_centro_custos && item.id_dominio_item == id_status_centro_custos) {
                opt.selected = true;
            }

            select_status_centro_custos.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}
//#endregion


//#region CATEGORIA_DESPESA

// -----cadastro CATEGORIA_DESPESA

async function CadastrarCategoriaDespesa(formID) {
    if (NotificarCampos(formID)) {

        const id_sub_categoria_despesa = (PegarValor("categoria_despesa_id_categoria_despesa") === "") ? null : PegarValor("categoria_despesa_id_categoria_despesa");
        const id_cor_categoria_despesa = (PegarValor("cor_categoria_id_categoria_despesa") === "") ? null : PegarValor("cor_categoria_id_categoria_despesa");

        const descricao_categoria_despesa = (PegarValor("descricao_categoria_despesa") === "") ? null : PegarValor("descricao_categoria_despesa");
        const id_tipo_categoria_despesa = (PegarValor("tipo_categoria_id_categoria_despesa") === "") ? null : PegarValor("tipo_categoria_id_categoria_despesa");
        const id_status_categoria_despesa = (PegarValor("status_categoria_id_categoria_despesa") === "") ? null : PegarValor("status_categoria_id_categoria_despesa");

        const id_centro_custos_categoria_despesa = (PegarValor("centro_custos_id_categoria_despesa") === "") ? null : PegarValor("centro_custos_id_categoria_despesa");

        const dadosEnviar = {
            endpoint: API_CADASTRAR_CATEGORIA_DESPESA,

            categoria_despesa_id_categoria_despesa: id_sub_categoria_despesa,
            nome_categoria_despesa: PegarValor("nome_categoria_despesa"),
            descricao_categoria_despesa: descricao_categoria_despesa,
            cor_categoria_despesa: id_cor_categoria_despesa,
            tipo_categoria_despesa: id_tipo_categoria_despesa,
            status_categoria_despesa: id_status_categoria_despesa,
            centro_custos_id_categoria_despesa: id_centro_custos_categoria_despesa,

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                CarregarCategoriaDespesa();

                // 1º PRIMEIRO: Limpa o formulário (faz o select voltar para "")
                LimparCamposFormulario("form_categoria_despesa");
                CarregarSuperiorCategoriaDespesa();

                // 2º DEPOIS: Avisa a função do Select Cor que o valor agora mudou para "", fazendo o campo cor aparecer novamente
                $('#categoria_despesa_id_categoria_despesa').trigger('change');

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

async function CarregarCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_CATEGORIA_DESPESA,
    };

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCategoriaDespesa(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }
}

async function AlterarCategoriaDespesa(formID) {
    if (NotificarCampos(formID)) {

        const id_sub_categoria_despesa = (PegarValor("alterar_categoria_despesa_id_categoria_despesa") === "") ? null : PegarValor("alterar_categoria_despesa_id_categoria_despesa");
        const id_cor_categoria_despesa = (PegarValor("alterar_cor_categoria_id_categoria_despesa") === "") ? null : PegarValor("alterar_cor_categoria_id_categoria_despesa");

        const dadosEnviar = {
            endpoint: API_ALTERAR_CATEGORIA_DESPESA,

            alterar_categoria_despesa_id_categoria_despesa: id_sub_categoria_despesa,
            alterar_nome_categoria_despesa: PegarValor("alterar_nome_categoria_despesa"),
            alterar_descricao_categoria_despesa: PegarValor("alterar_descricao_categoria_despesa"),
            alterar_cor_categoria_despesa: id_cor_categoria_despesa,
            alterar_tipo_categoria_despesa: PegarValor("alterar_tipo_categoria_id_categoria_despesa"),
            alterar_status_categoria_despesa: PegarValor("alterar_status_categoria_id_categoria_despesa"),
            alterar_centro_custos_id_categoria_despesa: PegarValor("alterar_centro_custos_id_categoria_despesa"),

            id_categoria_despesa: PegarValor("id_alterar_categoria_despesa"),

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes("alterar_categoria_despesa");
                FecharModal("alterar_categoria_despesa");
                CarregarCategoriaDespesa();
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

async function ExcluirCategoriaDespesa() {


    const dadosEnviar = {
        endpoint: API_EXCLUIR_CATEGORIA_DESPESA,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_categoria_despesa: parseInt(document.getElementById("id_excluir_categoria_despesa").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            FecharModal("excluir_categoria_despesa");
            CarregarCategoriaDespesa();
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

async function FiltrarCategoriaDespesa() {
    let nomeCategoriaDespesa = document.getElementById("filtrar_categoria_despesa").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeCategoriaDespesa.trim() === "") {
        CarregarCategoriaDespesa();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeCategoriaDespesa.length < 3) {
        CarregarCategoriaDespesa();
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_CATEGORIA_DESPESA,

        nome_categoria_despesa: PegarValor("filtrar_categoria_despesa")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCategoriaDespesa(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaCategoriaDespesa(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro CATEGORIA_DESPESA


async function VerificarNomeCategoriaDespesa(tipo) {

    // Define os IDs dinamicamente baseado no tipo (cad = cadastro, alt = alteração)
    const sufixoInput = tipo === 'formAltCatDesp' ? "alterar_nome_categoria_despesa" : "nome_categoria_despesa";
    const sufixoPai = tipo === 'formAltCatDesp' ? "alterar_categoria_despesa_id_categoria_despesa" : "categoria_despesa_id_categoria_despesa";
    const sufixoBtn = tipo === 'formAltCatDesp' ? "btn_alterar" : "btn_salvar";

    // Captura os elementos corretos da tela
    const inputNome = document.getElementById(sufixoInput);
    const nomeDigitado = PegarValor(sufixoInput);
    const btnSalvar = document.getElementById(sufixoBtn);

    console.log("qual btn é: " + btnSalvar)

    const elementoCategoria = document.getElementById("id_alterar_categoria_despesa");

    btnSalvar.disabled = false;

    // Se o campo estiver vazio ou tiver menos de 3 letras, limpa as classes de validação e trava o botão
    if (nomeDigitado.length < 3) {
        if (btnSalvar) btnSalvar.disabled = true;
        if (inputNome) {
            inputNome.classList.remove("is-invalid", "is-valid");
        }
        return;
    }

    const valorPai = PegarValor(sufixoPai);
    const id_sub_categoria_despesa = (valorPai === "") ? null : valorPai;

    // Se o elemento existir, pega o valor dele. Se não existir ou estiver vazio, crava null
    const idCategoria = (elementoCategoria && elementoCategoria.value !== "") ? elementoCategoria.value : null;

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_CATEGORIA_DESPESA,
        nome_categoria_despesa: nomeDigitado,
        categoria_despesa_id_categoria_despesa: id_sub_categoria_despesa,
        id_categoria_despesa: idCategoria
    };


    console.log(dadosEnviar)

    try {
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }


        if (objDados.status === "SUCESSO") {

            const validacaoNome = objDados.result;

            // --- FILTRO DE VALIDAÇÕES COM BASE NO CONTEXTO ATUAL ---

            if (id_sub_categoria_despesa === null) {
                // SE NÃO TEM PAI: Regras exclusivas para Categoria Principal
                if (validacaoNome.bloq_principal_principal === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode ser igual a outra categoria principal.", COR_MSG_ATENCAO);
                    return;
                }

                if (validacaoNome.bloq_principal_sub === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode ser igual a nenhuma subcategoria.", COR_MSG_ATENCAO);
                    return;
                }
            } else {
                // SE TEM PAI: Regras exclusivas para Subcategoria
                if (validacaoNome.bloq_sub_principal === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Subcategoria não pode ter nome de categoria principal.", COR_MSG_ATENCAO);
                    return;
                }

                if (validacaoNome.bloq_sub_irma === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode repetir entre subcategorias do mesmo pai.", COR_MSG_ATENCAO);
                    return;
                }
            }

            // Validação geral de vínculo de registros
            if (validacaoNome.bloq_exclusao_filhos === 1) {
                if (btnSalvar) btnSalvar.disabled = true;
                if (inputNome) estiloCasoErro(inputNome);
                Mensagem("Essa categoria pai possui registros alocados. Realoque ou exclua os itens pertenentes antes de realocar ou excluir essa categoria pai", COR_MSG_ATENCAO);
                return;
            }

            // --- SE PASSOU PELOS FILTROS DO CONTEXTO, O NOME É VÁLIDO ---
            if (btnSalvar) btnSalvar.disabled = false;
            if (inputNome) {
                estiloCasoAcerto(inputNome);
            }
            Mensagem("O nome é válido para cadastro.", COR_MSG_SUCESSO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}

async function VerificarExcluirNomeCategoriaDespesa() {

    // Captura os elementos de controle de bloqueio da modal
    const btnSim = document.getElementById("btn_confirmar_exclusao");
    const containerBloqueio = document.getElementById("container_bloqueio_exclusao");
    const listaFilhos = document.getElementById("lista_filhos_exclusao");

    // Reset do estado inicial da modal (esconde avisos e libera o botão)
    if (btnSim)
        btnSim.disabled = false;

    if (containerBloqueio)
        containerBloqueio.style.display = "none";

    if (listaFilhos)
        listaFilhos.innerHTML = "";

    try {
        // 2. Faz a chamada para buscar filhos alocados a esse ID
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_BUSCAR_FILHOS_CATEGORIA,
                id_categoria_despesa: PegarValor("id_excluir_categoria_despesa")
            })
        });

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status === "SUCESSO") {
            const subcategoriasFilhas = objDados.result; // Espera-se um array do banco

            // 3. Se retornar algum registro, significa que TEM filhos alocados. TRAVA TUDO.
            if (subcategoriasFilhas && subcategoriasFilhas.length > 0) {
                if (btnSim)
                    btnSim.disabled = true; // Trava o botão "Sim"

                if (containerBloqueio)
                    containerBloqueio.style.display = "block"; // Mostra o alerta

                // Preenche a listagem dinâmica com o nome das subcategorias filhas
                subcategoriasFilhas.forEach(filho => {
                    const li = document.createElement("li");
                    li.textContent = filho.nome_categoria_despesa;

                    listaFilhos.appendChild(li);
                });

                Mensagem("Não é possível excluir uma categoria que possui subcategorias vinculadas.", COR_MSG_ATENCAO);
            }
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }

}

async function CarregarSuperiorCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SUPERIOR_CATEGORIA_DESPESA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_superior_categoria_despesa = objDados.result;

        const select_superior_categoria_despesa = document.getElementById("categoria_despesa_id_categoria_despesa");
        select_superior_categoria_despesa.innerHTML = "<option value=''>Categoria principal</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_superior_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_categoria_despesa;
            opt.text = item.nome_categoria_despesa;

            select_superior_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarSuperiorCategoriaDespesa(superior_categoria_despesa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SUPERIOR_CATEGORIA_DESPESA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_superior_categoria_despesa = objDados.result;

        const select_superior_categoria_despesa = document.getElementById("alterar_categoria_despesa_id_categoria_despesa");
        select_superior_categoria_despesa.innerHTML = "<option value=''>Categoria principal</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_superior_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_categoria_despesa;
            opt.text = item.nome_categoria_despesa;

            if (superior_categoria_despesa && item.id_categoria_despesa == superior_categoria_despesa) {
                opt.selected = true;
            }

            select_superior_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarCorCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_COR_CATEGORIA_DESPESA,

        id_cor_categoria_despesa: ITEM_COR_CATEGORIA_DESPESA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_cor_categoria_despesa = objDados.result;

        const select_cor_categoria_despesa = document.getElementById("cor_categoria_id_categoria_despesa");
        select_cor_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_cor_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.style.color = item.descricao_dominio_item;

            select_cor_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarCorCategoriaDespesa(id_cor_categoria_despesa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_COR_CATEGORIA_DESPESA,

        id_cor_categoria_despesa: ITEM_COR_CATEGORIA_DESPESA,
    }


    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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


        const listar_cor_categoria_despesa = objDados.result;

        console.log(listar_cor_categoria_despesa)

        const select_cor_categoria_despesa = document.getElementById("alterar_cor_categoria_id_categoria_despesa");
        select_cor_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_cor_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.style.color = item.descricao_dominio_item;

            if (id_cor_categoria_despesa && item.id_dominio_item == id_cor_categoria_despesa) {
                opt.selected = true;
            }

            select_cor_categoria_despesa.appendChild(opt);
        });



    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarTipoCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CATEGORIA_DESPESA,

        id_tipo_categoria_despesa: ITEM_TIPO_CATEGORIA_DESPESA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_categoria_despesa = objDados.result;

        const select_tipo_categoria_despesa = document.getElementById("tipo_categoria_id_categoria_despesa");
        select_tipo_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoCategoriaDespesa(id_tipo_categoria_despesa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CATEGORIA_DESPESA,

        id_tipo_categoria_despesa: ITEM_TIPO_CATEGORIA_DESPESA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_categoria_despesa = objDados.result;

        const select_tipo_categoria_despesa = document.getElementById("alterar_tipo_categoria_id_categoria_despesa");
        select_tipo_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_categoria_despesa && item.id_dominio_item == id_tipo_categoria_despesa) {
                opt.selected = true;
            }

            select_tipo_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarStatusCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CATEGORIA_DESPESA,

        id_status_categoria_despesa: ITEM_STATUS_CATEGORIA_DESPESA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_categoria_despesa = objDados.result;

        const select_status_categoria_despesa = document.getElementById("status_categoria_id_categoria_despesa");
        select_status_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_status_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarStatusCategoriaDespesa(id_status_categoria_despesa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CATEGORIA_DESPESA,

        id_status_categoria_despesa: ITEM_STATUS_CATEGORIA_DESPESA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_categoria_despesa = objDados.result;

        const select_status_categoria_despesa = document.getElementById("alterar_status_categoria_id_categoria_despesa");
        select_status_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;


            if (id_status_categoria_despesa && item.id_dominio_item == id_status_categoria_despesa) {
                opt.selected = true;
            }

            select_status_categoria_despesa.appendChild(opt);
        });

        console.log(id_status_categoria_despesa)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function CarregarCentroCustosCategoriaDespesa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CENTRO_CUSTOS_CATEGORIA_DESPESA

    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_centro_custos_categoria_despesa = objDados.result;

        const select_centro_custos_categoria_despesa = document.getElementById("centro_custos_id_categoria_despesa");
        select_centro_custos_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_centro_custos_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_centro_custos;
            opt.text = item.nome_centro_custos;

            select_centro_custos_categoria_despesa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarCentroCustosCategoriaDespesa(id_centro_custos_categoria_despesa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CENTRO_CUSTOS_CATEGORIA_DESPESA
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_centro_custos_categoria_despesa = objDados.result;

        const select_centro_custos_categoria_despesa = document.getElementById("alterar_centro_custos_id_categoria_despesa");
        select_centro_custos_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_centro_custos_categoria_despesa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_centro_custos;
            opt.text = item.nome_centro_custos;


            if (id_centro_custos_categoria_despesa && item.id_centro_custos == id_centro_custos_categoria_despesa) {
                opt.selected = true;
            }

            select_centro_custos_categoria_despesa.appendChild(opt);
        });

        //console.log(id_status_categoria_despesa)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

//#endregion


//#region CATEGORIA_RECEITA

///----------- cadastro CATEGORIA_RECEITA

async function CadastrarCategoriaReceita(formID) {
    if (NotificarCampos(formID)) {

        const id_sub_categoria_receita = (PegarValor("categoria_receita_id_categoria_receita") === "") ? null : PegarValor("categoria_receita_id_categoria_receita");
        const id_cor_categoria_receita = (PegarValor("cor_categoria_id_categoria_receita") === "") ? null : PegarValor("cor_categoria_id_categoria_receita");

        const descricao_categoria_receita = (PegarValor("descricao_categoria_receita") === "") ? null : PegarValor("descricao_categoria_receita");
        const id_tipo_categoria_receita = (PegarValor("tipo_categoria_id_categoria_receita") === "") ? null : PegarValor("tipo_categoria_id_categoria_receita");
        const id_status_categoria_receita = (PegarValor("status_categoria_id_categoria_receita") === "") ? null : PegarValor("status_categoria_id_categoria_receita");

        const dadosEnviar = {
            endpoint: API_CADASTRAR_CATEGORIA_RECEITA,

            categoria_receita_id_categoria_receita: id_sub_categoria_receita,
            nome_categoria_receita: PegarValor("nome_categoria_receita"),
            descricao_categoria_receita: descricao_categoria_receita,
            cor_categoria_receita: id_cor_categoria_receita,
            tipo_categoria_receita: id_tipo_categoria_receita,
            status_categoria_receita: id_status_categoria_receita,

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                CarregarCategoriaReceita();

                // 1º PRIMEIRO: Limpa o formulário (faz o select voltar para "")
                LimparCamposFormulario("form_categoria_receita");
                CarregarSuperiorCategoriaReceita();

                // 2º DEPOIS: Avisa a função do Select Cor que o valor agora mudou para "", fazendo o campo cor aparecer novamente
                $('#categoria_receita_id_categoria_receita').trigger('change');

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

async function CarregarCategoriaReceita() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_CATEGORIA_RECEITA,

        tipo_categoria_receita: ITEM_TIPO_CATEGORIA_RECEITA,
        status_categoria_receita: ITEM_STATUS_CATEGORIA_RECEITA,
        cor_categoria_receita: ITEM_COR_CATEGORIA_RECEITA

    };

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCategoriaReceita(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }

}

async function AlterarCategoriaReceita(formID) {
    if (NotificarCampos(formID)) {

        const id_sub_categoria_receita = (PegarValor("alterar_categoria_receita_id_categoria_receita") === "") ? null : PegarValor("alterar_categoria_receita_id_categoria_receita");
        const id_cor_categoria_receita = (PegarValor("alterar_cor_categoria_id_categoria_receita") === "") ? null : PegarValor("alterar_cor_categoria_id_categoria_receita");
        const id_tipo_categoria_receita = (PegarValor("alterar_tipo_categoria_id_categoria_receita") === "") ? null : PegarValor("alterar_tipo_categoria_id_categoria_receita");
        const id_status_categoria_receita = (PegarValor("alterar_status_categoria_id_categoria_receita") === "") ? null : PegarValor("alterar_status_categoria_id_categoria_receita");
        const descricao_categoria_receita = (PegarValor("alterar_descricao_categoria_receita") === "") ? null : PegarValor("alterar_descricao_categoria_receita");

        const dadosEnviar = {
            endpoint: API_ALTERAR_CATEGORIA_RECEITA,

            alterar_categoria_receita_id_categoria_receita: id_sub_categoria_receita,
            alterar_nome_categoria_receita: PegarValor("alterar_nome_categoria_receita"),
            alterar_descricao_categoria_receita: descricao_categoria_receita,
            alterar_cor_categoria_receita: id_cor_categoria_receita,
            alterar_tipo_categoria_receita: id_tipo_categoria_receita,
            alterar_status_categoria_receita: id_status_categoria_receita,

            id_categoria_receita: PegarValor("id_alterar_categoria_receita"),

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes("alterar_categoria_receita");
                FecharModal("alterar_categoria_receita");
                CarregarCategoriaReceita();
                CarregarSuperiorCategoriaReceita();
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

async function ExcluirCategoriaReceita() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_CATEGORIA_RECEITA,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_categoria_receita: parseInt(document.getElementById("id_excluir_categoria_receita").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            FecharModal("excluir_categoria_receita");
            CarregarCategoriaReceita();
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

async function FiltrarCategoriaReceita() {
    let nomeCategoriaReceita = document.getElementById("filtrar_categoria_receita").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeCategoriaReceita.trim() === "") {
        CarregarCategoriaReceita();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeCategoriaReceita.length < 3) {
        CarregarCategoriaReceita();
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_CATEGORIA_RECEITA,

        nome_categoria_receita: PegarValor("filtrar_categoria_receita")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCategoriaReceita(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaCategoriaReceita(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///------------ Suporte ao cadastro CATEGORIA_RECEITA

async function VerificarNomeCategoriaReceita(tipo) {

    // Define os IDs dinamicamente baseado no tipo (cad = cadastro, alt = alteração)
    const sufixoInput = tipo === 'formAltCatDesp' ? "alterar_nome_categoria_receita" : "nome_categoria_receita";
    const sufixoPai = tipo === 'formAltCatDesp' ? "alterar_categoria_receita_id_categoria_receita" : "categoria_receita_id_categoria_receita";
    const sufixoBtn = tipo === 'formAltCatDesp' ? "btn_alterar" : "btn_salvar";

    // Captura os elementos corretos da tela
    const inputNome = document.getElementById(sufixoInput);
    const nomeDigitado = PegarValor(sufixoInput);
    const btnSalvar = document.getElementById(sufixoBtn);

    console.log("qual btn é: " + btnSalvar)

    const elementoCategoria = document.getElementById("id_alterar_categoria_receita");

    btnSalvar.disabled = false;

    // Se o campo estiver vazio ou tiver menos de 3 letras, limpa as classes de validação e trava o botão
    if (nomeDigitado.length < 3) {
        if (btnSalvar) btnSalvar.disabled = true;
        if (inputNome) {
            inputNome.classList.remove("is-invalid", "is-valid");
        }
        return;
    }

    const valorPai = PegarValor(sufixoPai);
    const id_sub_categoria_receita = (valorPai === "") ? null : valorPai;

    // Se o elemento existir, pega o valor dele. Se não existir ou estiver vazio, crava null
    const idCategoria = (elementoCategoria && elementoCategoria.value !== "") ? elementoCategoria.value : null;

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_CATEGORIA_RECEITA,

        nome_categoria_receita: nomeDigitado,
        categoria_receita_id_categoria_receita: id_sub_categoria_receita,
        id_categoria_receita: idCategoria
    };

    console.log(dadosEnviar)

    try {
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status === "SUCESSO") {

            const validacaoNome = objDados.result;

            // --- FILTRO DE VALIDAÇÕES COM BASE NO CONTEXTO ATUAL ---

            if (id_sub_categoria_receita === null) {
                // SE NÃO TEM PAI: Regras exclusivas para Categoria Principal
                if (validacaoNome.bloq_principal_principal === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode ser igual a outra categoria principal.", COR_MSG_ATENCAO);
                    return;
                }

                if (validacaoNome.bloq_principal_sub === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode ser igual a nenhuma subcategoria.", COR_MSG_ATENCAO);
                    return;
                }
            } else {
                // SE TEM PAI: Regras exclusivas para Subcategoria
                if (validacaoNome.bloq_sub_principal === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Subcategoria não pode ter nome de categoria principal.", COR_MSG_ATENCAO);
                    return;
                }

                if (validacaoNome.bloq_sub_irma === 1) {
                    if (btnSalvar) btnSalvar.disabled = true;
                    if (inputNome) estiloCasoErro(inputNome);
                    Mensagem("Não pode repetir entre subcategorias do mesmo pai.", COR_MSG_ATENCAO);
                    return;
                }
            }

            // Validação geral de vínculo de registros
            if (validacaoNome.bloq_exclusao_filhos === 1) {
                if (btnSalvar) btnSalvar.disabled = true;
                if (inputNome) estiloCasoErro(inputNome);
                Mensagem("Essa categoria pai possui registros alocados. Realoque ou exclua os itens pertenentes antes de realocar ou excluir essa categoria pai", COR_MSG_ATENCAO);
                return;
            }

            // --- SE PASSOU PELOS FILTROS DO CONTEXTO, O NOME É VÁLIDO ---
            if (btnSalvar) btnSalvar.disabled = false;
            if (inputNome) {
                estiloCasoAcerto(inputNome);
            }
            Mensagem("O nome é válido para cadastro.", COR_MSG_SUCESSO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}

async function VerificarExcluirNomeCategoriaReceita() {

    // Captura os elementos de controle de bloqueio da modal
    const btnSim = document.getElementById("btn_confirmar_exclusao");
    const containerBloqueio = document.getElementById("container_bloqueio_exclusao");
    const listaFilhos = document.getElementById("lista_filhos_exclusao");

    // Reset do estado inicial da modal (esconde avisos e libera o botão)
    if (btnSim)
        btnSim.disabled = false;

    if (containerBloqueio)
        containerBloqueio.style.display = "none";

    if (listaFilhos)
        listaFilhos.innerHTML = "";

    try {
        // 2. Faz a chamada para buscar filhos alocados a esse ID
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_BUSCAR_FILHOS_CATEGORIA_RECEITA,
                id_categoria_receita: PegarValor("id_excluir_categoria_receita")
            })
        });

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status === "SUCESSO") {
            const subcategoriasFilhas = objDados.result; // Espera-se um array do banco

            // 3. Se retornar algum registro, significa que TEM filhos alocados. TRAVA TUDO.
            if (subcategoriasFilhas && subcategoriasFilhas.length > 0) {
                if (btnSim)
                    btnSim.disabled = true; // Trava o botão "Sim"

                if (containerBloqueio)
                    containerBloqueio.style.display = "block"; // Mostra o alerta

                // Preenche a listagem dinâmica com o nome das subcategorias filhas
                subcategoriasFilhas.forEach(filho => {
                    const li = document.createElement("li");
                    li.textContent = filho.nome_categoria_receita;

                    listaFilhos.appendChild(li);
                });

                Mensagem("Não é possível excluir uma categoria que possui subcategorias vinculadas.", COR_MSG_ATENCAO);
            }
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }

}

async function CarregarSuperiorCategoriaReceita() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SUPERIOR_CATEGORIA_RECEITA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_superior_categoria_receita = objDados.result;

        const select_superior_categoria_receita = document.getElementById("categoria_receita_id_categoria_receita");
        select_superior_categoria_receita.innerHTML = "<option value=''>Categoria principal</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_superior_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_categoria_receita;
            opt.text = item.nome_categoria_receita;

            select_superior_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarSuperiorCategoriaReceita(superior_categoria_receita) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SUPERIOR_CATEGORIA_RECEITA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_superior_categoria_receita = objDados.result;

        const select_superior_categoria_receita = document.getElementById("alterar_categoria_receita_id_categoria_receita");
        select_superior_categoria_receita.innerHTML = "<option value=''>Categoria principal</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_superior_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_categoria_receita;
            opt.text = item.nome_categoria_receita;

            if (superior_categoria_receita && item.id_categoria_receita == superior_categoria_receita) {
                opt.selected = true;
            }

            select_superior_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarCorCategoriaReceita() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_COR_CATEGORIA_RECEITA,

        id_cor_categoria_receita: ITEM_COR_CATEGORIA_RECEITA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_cor_categoria_receita = objDados.result;

        const select_cor_categoria_receita = document.getElementById("cor_categoria_id_categoria_receita");
        select_cor_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_cor_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.style.color = item.descricao_dominio_item;

            select_cor_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarCorCategoriaReceita(id_cor_categoria_receita) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_COR_CATEGORIA_RECEITA,

        id_cor_categoria_receita: ITEM_COR_CATEGORIA_RECEITA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_cor_categoria_receita = objDados.result;

        console.log(listar_cor_categoria_receita)

        const select_cor_categoria_receita = document.getElementById("alterar_cor_categoria_id_categoria_receita");
        select_cor_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_cor_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.style.color = item.descricao_dominio_item;

            if (id_cor_categoria_receita && item.id_dominio_item == id_cor_categoria_receita) {
                opt.selected = true;
            }

            select_cor_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarTipoCategoriaReceita() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CATEGORIA_RECEITA,

        id_tipo_categoria_receita: ITEM_TIPO_CATEGORIA_RECEITA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_categoria_receita = objDados.result;

        const select_tipo_categoria_receita = document.getElementById("tipo_categoria_id_categoria_receita");
        select_tipo_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoCategoriaReceita(id_tipo_categoria_receita) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_CATEGORIA_RECEITA,

        id_tipo_categoria_receita: ITEM_TIPO_CATEGORIA_RECEITA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_categoria_receita = objDados.result;

        const select_tipo_categoria_receita = document.getElementById("alterar_tipo_categoria_id_categoria_receita");
        select_tipo_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_categoria_receita && item.id_dominio_item == id_tipo_categoria_receita) {
                opt.selected = true;
            }

            select_tipo_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarStatusCategoriaReceita() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CATEGORIA_RECEITA,

        id_status_categoria_receita: ITEM_STATUS_CATEGORIA_RECEITA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_categoria_receita = objDados.result;

        const select_status_categoria_receita = document.getElementById("status_categoria_id_categoria_receita");
        select_status_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_status_categoria_receita.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarStatusCategoriaReceita(id_status_categoria_receita) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_CATEGORIA_RECEITA,

        id_status_categoria_receita: ITEM_STATUS_CATEGORIA_RECEITA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_status_categoria_receita = objDados.result;

        const select_status_categoria_receita = document.getElementById("alterar_status_categoria_id_categoria_receita");
        select_status_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_status_categoria_receita.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;


            if (id_status_categoria_receita && item.id_dominio_item == id_status_categoria_receita) {
                opt.selected = true;
            }

            select_status_categoria_receita.appendChild(opt);
        });

        console.log(id_status_categoria_receita)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

//#endregion


//#region MOVIMENTACAO_FINANCEIRA

async function CadastrarMovFinanceira(formID) {

    if (NotificarCampos(formID)) {

        const valorMovFin = parseInt(transformarEmInteiro(PegarValor('valor_mov_financeira'))) || 0;
        const valorDescontoMovFin = parseInt(transformarEmInteiro(PegarValor('valor_desconto_mov_financeira'))) || 0;

        const dadosEnviar = {
            endpoint: API_CADASTRAR_EM_ABERTO_MOV_FINANCEIRA,

            //centro_custos_id_mov_financeira: parseInt(PegarValor('centro_custos_id_mov_financeira')),
            conta_id_mov_financeira: PegarValor('conta_id_mov_financeira'),
            tipo_mov_id_mov_financeira: PegarValor('tipo_id_mov_financeira'),
            categoria_despesa_id_mov_financeira: parseInt(PegarValor('categoria_despesa_id_mov_financeira')),
            fonte_receita_id_mov_financeira: parseInt(PegarValor('categoria_receita_id_mov_financeira')),
            paciente_id_mov_financeira: parseInt(PegarValor('paciente_id_mov_financeira')),
            pessoa_id_mov_financeira: parseInt(PegarValor('pessoa_id_mov_financeira')),
            descricao_mov_financeira: PegarValor('descricao_mov_financeira'),
            valor_mov_financeira: valorMovFin,
            valor_desconto_mov_financeira: valorDescontoMovFin,
            data_vencimento_mov_financeira: PegarValor('data_vencimento_mov_financeira'),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparCamposFormulario("form_movimentacao_financeira");
                MostrarElemento("div_fonte", false);
                MostrarElemento("div_categoria", false);
                MostrarElemento("paciente_id_mov_financeira", false);
                MostrarElemento("pessoa_id_mov_financeira", false);
                CarregarMovFinanceira(); // busca a lista atualizada e chama RenderizarTabelaMovFinanceira internamente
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

async function AlterarMovFinanceira(formID) {

    if (NotificarCampos(formID)) {

        //const valorMovFin = transformarEmInteiro(PegarValor('alterar_valor_mov_financeira'));
        //const valorDescontoMovFin = transformarEmInteiro(PegarValor('alterar_desconto_valor_mov_financeira'));

        const dadosEnviar = {
            endpoint: API_ALTERAR_MOV_FINANCEIRA,

            //alterar_centro_custos_id_mov_financeira: parseInt(PegarValor('alterar_centro_custos_id_mov_financeira')),
            alterar_conta_id_mov_financeira: parseInt(PegarValor('alterar_conta_id_mov_financeira')),
            alterar_tipo_mov_id_mov_financeira: parseInt(PegarValor('alterar_tipo_id_mov_financeira')),
            alterar_categoria_despesa_id_mov_financeira: parseInt(PegarValor('alterar_categoria_despesa_id_mov_financeira')),
            alterar_fonte_receita_id_mov_financeira: parseInt(PegarValor('alterar_categoria_receita_id_mov_financeira')),
            alterar_paciente_id_mov_financeira: parseInt(PegarValor('alterar_paciente_id_mov_financeira')),
            alterar_pessoa_id_mov_financeira: parseInt(PegarValor('alterar_pessoa_id_mov_financeira')),
            alterar_descricao_mov_financeira: PegarValor('alterar_descricao_mov_financeira'),
            //alterar_valor_mov_financeira: valorMovFin,
            //alterar_valor_desconto_mov_financeira: valorDescontoMovFin,
            alterar_data_vencimento_mov_financeira: converterDataBRParaISO(PegarValor('alterar_data_vencimento_mov_financeira')),

            id_mov_financeira: parseInt(PegarValor('id_alterar_mov_financeira')),
        };

        console.log(dadosEnviar);

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID); // Padronizado com o formID
                LimparCamposFormulario(formID); // Limpa os inputs usando o parâmetro recebido
                MostrarElemento("alterar_div_fonte", false);
                MostrarElemento("alterar_div_categoria", false);
                MostrarElemento("alterar_paciente_id_mov_financeira", false);
                //MostrarElemento("alterar_pessoa_id_mov_financeira", false);
                FecharModal("alterar_mov_financeira");

                // Atualiza ambas as tabelas da tela
                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();

                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO);
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function CarregarMovFinanceira() {

    const dadosEnviar = {
        endpoint: API_CARREGAR_MOV_FINANCEIRA
    };

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaMovFinanceira(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }

}


///----------- conciliacao e fechamento de periodo

async function AlterarStatusConciliacaoMovFinanceira(id_mov_financeira, status_atual) {

    //const novo_status = (status_atual === MOV_FINANCEIRA_CONCILIADA) ? MOV_FINANCEIRA_NAO_CONCILIADA : MOV_FINANCEIRA_CONCILIADA;

    // Dados que serão enviados para a API
    const dadosEnviar = {
        endpoint: API_STATUS_CONCILIACAO_MOV_FINANCEIRA,

        conciliacao_mov_financeira: status_atual,
        id_mov_financeira: id_mov_financeira
    };

    try {
        // Load();

        const response = await fetch(BASE_URL_API_FINANCEIRO(), { // Ajuste para a URL correta da API de finanças
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) {
            throw new Error(MSG_ERRO_CALL_API);
        }

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
            CarregarMovFinanceira(); // Ajustado para atualizar a tabela de finanças
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        // RemoverLoad();
    }
}

async function FiltrarMovFinanceira() {
    let nomeCategoriaReceita = document.getElementById("filtrar_categoria_receita").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeCategoriaReceita.trim() === "") {
        CarregarCategoriaReceita();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeCategoriaReceita.length < 3) {
        CarregarCategoriaReceita();
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_CATEGORIA_RECEITA,

        nome_categoria_receita: PegarValor("filtrar_categoria_receita")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaCategoriaReceita(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaCategoriaReceita(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}
///----------- Suporte ao cadastro

/*
async function CarregarCentroCustosMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CENTRO_CUSTOS_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_centro_custos = objDados.result;

        const select_centro_custos = document.getElementById("centro_custos_id_mov_financeira");
        select_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_centro_custos;
            opt.text = item.nome_centro_custos;

            select_centro_custos.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}
*/
/*
async function CarregarAlterarCentroCustosMovFin(id_centro_custos) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CENTRO_CUSTOS_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_centro_custos = objDados.result;

        const select_centro_custos = document.getElementById("alterar_centro_custos_id_mov_financeira");
        select_centro_custos.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_centro_custos.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_centro_custos;
            opt.text = item.nome_centro_custos;

            if (id_centro_custos && item.id_centro_custos == id_centro_custos) {
                opt.selected = true;
            }

            select_centro_custos.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}
*/

async function CarregarContaBancariaMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CONTA_BANCARIA_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById("conta_id_mov_financeira");
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_conta;
            opt.text = item.nome_conta + ' - ' + item.nome_tipo_cc;

            select_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarContaBancariaMovFin(id_conta_bancaria) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CONTA_BANCARIA_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById("alterar_conta_id_mov_financeira");
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_conta;
            opt.text = item.nome_conta + ' - ' + item.nome_tipo_cc;

            if (id_conta_bancaria && item.id_conta == id_conta_bancaria) {
                opt.selected = true;
            }

            select_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarTipoMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_MOV_FIN,
    }

    //console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo_mov_fin = objDados.result;

        const select_tipo_mov_fin = document.getElementById("tipo_id_mov_financeira");
        select_tipo_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_mov_fin.appendChild(opt);
        });

        // Força a atualização do estado das divs após carregar o select
        AlternarTipo('tipo_id_mov_financeira', 'div_fonte', 'div_categoria');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarTipoMovFin(id_tipo_mov, ehParcelaDePlano) {
    const ID_TIPO_ENTRADA = 118;
    const ID_TIPO_SAIDA = 119;
    const ID_TIPO_ACOLHIMENTO_BENEFICENTE = 126;

    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_MOV_FIN,
    }

    try {
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        // Regra de negócio: plano => Entrada + Acolhimento Beneficente | avulsa => Entrada + Saída
        const listar_tipo_mov_fin = objDados.result.filter((item) => {
            if (ehParcelaDePlano) {
                return item.id_dominio_item == ID_TIPO_ENTRADA || item.id_dominio_item == ID_TIPO_ACOLHIMENTO_BENEFICENTE;
            }
            return item.id_dominio_item == ID_TIPO_ENTRADA || item.id_dominio_item == ID_TIPO_SAIDA;
        });

        console.log(objDados.result)

        const select_tipo_mov_fin = document.getElementById("alterar_tipo_id_mov_financeira");
        select_tipo_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        listar_tipo_mov_fin.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_mov && item.id_dominio_item == id_tipo_mov) {
                opt.selected = true;
            }

            select_tipo_mov_fin.appendChild(opt);
        });

        AlternarTipo('alterar_tipo_id_mov_financeira', 'alterar_div_fonte', 'alterar_div_categoria');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
    }
}

async function CarregarCategoriaDespesaMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_DESPESA_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_categoria_despesa = objDados.result;
        const select_categoria_despesa = document.getElementById("categoria_despesa_id_mov_financeira");

        select_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // 1. Separa as categorias pai (categoria_despesa_id_categoria_despesa IS NULL)
        const categoriasPai = listar_categoria_despesa.filter(
            item => item.categoria_despesa_id_categoria_despesa === null
        );

        // 2. Monta a estrutura de optgroups
        categoriasPai.forEach(pai => {
            // Busca as subcategorias pertencentes a este pai
            const subcategorias = listar_categoria_despesa.filter(
                sub => sub.categoria_despesa_id_categoria_despesa === pai.id_categoria_despesa
            );

            if (subcategorias.length > 0) {
                // Cria o grupo visual para o pai
                const group = document.createElement('optgroup');
                group.label = pai.nome_categoria_despesa;

                subcategorias.forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id_categoria_despesa;
                    opt.text = sub.nome_categoria_despesa;


                    group.appendChild(opt);
                });

                select_categoria_despesa.appendChild(group);
            } else {
                // Cria o grupo para o pai sem filhas, mantendo o rótulo inselecionável
                const group = document.createElement('optgroup');
                group.label = pai.nome_categoria_despesa;


                select_categoria_despesa.appendChild(group);
            }
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarCategoriaDespesaMovFin(id_cat_desp) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_DESPESA_MOV_FIN,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_categoria_despesa = objDados.result;
        const select_categoria_despesa = document.getElementById("alterar_categoria_despesa_id_mov_financeira");

        select_categoria_despesa.innerHTML = "<option value=''>Selecione</option>";

        // 1. Separa as categorias pai (categoria_despesa_id_categoria_despesa IS NULL)
        const categoriasPai = listar_categoria_despesa.filter(
            item => item.categoria_despesa_id_categoria_despesa === null
        );

        // 2. Monta a estrutura de optgroups
        categoriasPai.forEach(pai => {
            // Busca as subcategorias pertencentes a este pai
            const subcategorias = listar_categoria_despesa.filter(
                sub => sub.categoria_despesa_id_categoria_despesa === pai.id_categoria_despesa
            );

            const group = document.createElement('optgroup');
            group.label = pai.nome_categoria_despesa;

            subcategorias.forEach(sub => {
                const opt = document.createElement('option');
                opt.value = sub.id_categoria_despesa;
                opt.text = sub.nome_categoria_despesa;

                if (id_cat_desp && sub.id_categoria_despesa == id_cat_desp) { // "sub" no lugar de "item"
                    opt.selected = true;
                }

                group.appendChild(opt);
            });

            select_categoria_despesa.appendChild(group);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarCategoriaReceitaMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_RECEITA_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_categoria_receita = objDados.result;
        const select_categoria_receita = document.getElementById("categoria_receita_id_mov_financeira");

        select_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // 1. Separa as categorias pai (categoria_receita_id_categoria_receita IS NULL)
        const categoriasPai = listar_categoria_receita.filter(
            item => item.categoria_receita_id_categoria_receita === null
        );

        // 2. Monta a estrutura de optgroups
        categoriasPai.forEach(pai => {
            // Busca as subcategorias pertencentes a este pai
            const subcategorias = listar_categoria_receita.filter(
                sub => sub.categoria_receita_id_categoria_receita === pai.id_categoria_receita
            );

            if (subcategorias.length > 0) {
                // Cria o grupo visual para o pai
                const group = document.createElement('optgroup');
                group.label = pai.nome_categoria_receita;

                subcategorias.forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id_categoria_receita;
                    opt.text = sub.nome_categoria_receita;
                    group.appendChild(opt);
                });

                select_categoria_receita.appendChild(group);
            } else {
                // Cria o grupo para o pai sem filhas, mantendo o rótulo inselecionável
                const group = document.createElement('optgroup');
                group.label = pai.nome_categoria_receita;

                select_categoria_receita.appendChild(group);
            }
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarCategoriaReceitaMovFin(id_cat_rec) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_RECEITA_MOV_FIN,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_categoria_receita = objDados.result;
        const select_categoria_receita = document.getElementById("alterar_categoria_receita_id_mov_financeira");

        select_categoria_receita.innerHTML = "<option value=''>Selecione</option>";

        // 1. Separa as categorias pai (categoria_receita_id_categoria_receita IS NULL)
        const categoriasPai = listar_categoria_receita.filter(
            item => item.categoria_receita_id_categoria_receita === null
        );

        // 2. Monta a estrutura de optgroups
        categoriasPai.forEach(pai => {
            // Busca as subcategorias pertencentes a este pai
            const subcategorias = listar_categoria_receita.filter(
                sub => sub.categoria_receita_id_categoria_receita === pai.id_categoria_receita
            );

            const group = document.createElement('optgroup');
            group.label = pai.nome_categoria_receita;

            subcategorias.forEach(sub => {
                const opt = document.createElement('option');
                opt.value = sub.id_categoria_receita;
                opt.text = sub.nome_categoria_receita;

                if (id_cat_rec && sub.id_categoria_receita == id_cat_rec) {
                    opt.selected = true;
                }

                group.appendChild(opt);
            });

            select_categoria_receita.appendChild(group);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarPacientePgMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_MOV_FIN,
    }


    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_paciente_mov_fin = objDados.result;

        const select_paciente_mov_fin = document.getElementById("paciente_id_mov_financeira");
        select_paciente_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            select_paciente_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarPacientePgMovFin(id_paciente) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_paciente_mov_fin = objDados.result;

        const select_paciente_mov_fin = document.getElementById("alterar_paciente_id_mov_financeira");
        select_paciente_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            if (id_paciente && item.pessoa_id_paciente == id_paciente) {
                opt.selected = true;
            }

            select_paciente_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarPessoaMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_pessoa_mov_fin = objDados.result;

        const select_pessoa_mov_fin = document.getElementById("pessoa_id_mov_financeira");
        select_pessoa_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_pessoa_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_pessoa_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarPessoaMovFin(id_pessoa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_MOV_FIN,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_pessoa_mov_fin = objDados.result;

        const select_pessoa_mov_fin = document.getElementById("alterar_pessoa_id_mov_financeira");
        select_pessoa_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        listar_pessoa_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            if (id_pessoa && item.id_pessoa == id_pessoa) {
                opt.selected = true;
            }

            select_pessoa_mov_fin.appendChild(opt);
        });


    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarFormaPgMovFin() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_FORMA_PG_MOV_FIN,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_forma_mov_fin = objDados.result;

        const select_forma_mov_fin = document.getElementById("forma_pagamento_id_mov_financeira");
        select_forma_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_forma_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_forma_mov_fin.appendChild(opt);
        });


    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///----------- modais

async function ConfirmarBaixaMovFinanceira(formID) {
    if (NotificarCampos(formID)) {
        const dadosEnviar = {
            endpoint: API_BAIXA_MOV_FIN,

            forma_pagamento_id_mov_financeira: parseInt(PegarValor('forma_pagamento_id_mov_financeira')),
            id_mov_financeira: parseInt(PegarValor('id_baixa_mov_financeira')),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("baixa_mov_financeira");
                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();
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

async function ConfirmarCancelamentoMovFinanceira(formID) {
    if (NotificarCampos(formID)) {
        const dadosEnviar = {
            endpoint: API_CANCELAMENTO_MOV_FIN,

            motivo_cancelamento_mov_financeira: PegarValor('motivo_cancelamento_mov_financeira'),
            id_mov_financeira: parseInt(PegarValor('id_cancelamento_mov_financeira')),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("cancelar_mov_financeira");
                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)

            } else {
                Mensagem("Para o cancelamento completo do plano, execute a ação pela tela de Plano financeiro.", COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function ConfirmarRestaurarMovFinanceira(formID) {
    if (NotificarCampos(formID)) {
        const dadosEnviar = {
            endpoint: API_RESTAURAR_MOV_FIN,

            id_mov_financeira: parseInt(PegarValor('id_restaurar_mov_financeira')),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("restaurar_mov_financeira");
                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();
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

async function ConfirmarEstornoMovFinanceira(formID) {

    if (NotificarCampos(formID)) {
        const dadosEnviar = {
            endpoint: API_ESTORNO_MOV_FIN,

            motivo_estorno_mov_financeira: PegarValor('motivo_estorno_mov_financeira'),
            id_mov_financeira: parseInt(PegarValor('id_estorno_mov_financeira')),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("estornar_mov_financeira");
                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();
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

//#endregion



//#region PLANO_FINANCEIRO


async function CadastrarPlanoFinanceiro(formID) {

    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_PLANO_FINANCEIRO,

            paciente_id_plano_financeiro: parseInt(PegarValor('paciente_id_plano_financeiro')),
            pessoa_id_mov_financeira: parseInt(PegarValor('pessoa_id_plano_financeiro')),
            conta_id_mov_financeira: PegarValor('conta_id_plano_financeiro'),
            tipo_movimentacao_id_mov_financeira: PegarValor('tipo_id_plano_financeiro'),
            data_inicio_plano_financeiro: PegarValor('data_inicio_plano_financeiro'),
            qtd_parcelas_plano_financeiro: PegarValor('qtd_parcelas_plano_financeiro'),
            valor_total_plano_financeiro: parseInt(transformarEmInteiro(PegarValor('valor_plano_financeiro'))),
            valor_desconto_plano_financeiro: parseInt(transformarEmInteiro(PegarValor('valor_desconto_plano_financeiro'))),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparCamposFormulario("formPlanoFinanceiro");
                MostrarElemento("div_input_pessoa", false);
                CarregarPlanoFinanceiro();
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

async function CarregarPlanoFinanceiro() {

    const dadosEnviar = {
        endpoint: API_CARREGAR_DETALHADO_PLANO_FINANCEIRO
    };

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
            RenderizarTabelaPlanoFinanceiro(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }

}

//------ alteração plano financeiro


async function AlterarPlanoFinanceiroCompleto(formID) {

    if (NotificarCampos(formID)) {

        const valorBruto = transformarEmInteiro(PegarValor('alterar_valor_plano_financeiro'));
        const valorDesconto = transformarEmInteiro(PegarValor('alterar_desconto_plano_financeiro'));

        const dadosEnviar = {
            endpoint: API_ALTERAR_PLANO_FINANCEIRO_COMPLETO,

            alterar_conta_id_plano_financeiro: parseInt(PegarValor('alterar_conta_id_plano_financeiro')) || null,
            alterar_tipo_id_plano_financeiro: parseInt(PegarValor('alterar_tipo_id_plano_financeiro')),
            alterar_pessoa_id_plano_financeiro: parseInt(PegarValor('alterar_pessoa_id_plano_financeiro')) || null,
            alterar_data_inicio_plano_financeiro: converterDataBRParaISO(PegarValor('alterar_data_inicio_plano_financeiro')),
            alterar_qtd_parcela_plano_financeiro: parseInt(PegarValor('alterar_qtd_parcela_plano_financeiro')),
            alterar_valor_plano_financeiro: valorBruto,
            alterar_desconto_plano_financeiro: valorDesconto,

            id_plano_financeiro: parseInt(PegarValor('alterar_id_plano_financeiro')),
        };

        console.log(dadosEnviar);

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                LimparCamposFormulario(formID);
                FecharModal("alterar_plano_financeiro");

                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();

                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO);
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function AlterarPlanoFinanceiroRestrito(formID) {

    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_PLANO_FINANCEIRO_RESTRITO,

            alterar_conta_id_plano_financeiro_restrito: parseInt(PegarValor('alterar_conta_id_plano_financeiro_restrito')) || null,
            alterar_pessoa_id_plano_financeiro_restrito: parseInt(PegarValor('alterar_pessoa_id_plano_financeiro_restrito')) || null,
            alterar_data_inicio_plano_financeiro_restrito: converterDataBRParaISO(PegarValor('alterar_data_inicio_plano_financeiro_restrito')),

            id_plano_financeiro: parseInt(PegarValor('alt_rest_plano_id')),
        };

        console.log(dadosEnviar);

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                LimparCamposFormulario(formID);
                FecharModal("alterar_plano_financeiro_restrito");

                CarregarMovFinanceira();
                CarregarPlanoFinanceiro();

                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO);
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

//-----apoio ao cadastro


async function CarregarContaBancariaPlanoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CONTA_BANCARIA_PLANO_FINANCEIRO,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById("conta_id_plano_financeiro");
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_conta;
            opt.text = item.nome_conta + ' - ' + item.nome_tipo_cc;

            select_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarContaBancariaPlanoFinanceiro(formId, id_conta_bancaria) {

    let idContaBancaria;

    switch (formId) {
        case "form_alterar_plano_financeiro":
            idContaBancaria = "alterar_conta_id_plano_financeiro";
            break;
        case "form_alterar_plano_financeiro_restrito":
            idContaBancaria = "alterar_conta_id_plano_financeiro_restrito";
            break;
        case "formRenegociarPlano":
            idContaBancaria = "renegociar_conta_id_plano_financeiro";
            break;
        default:
            console.error("Formulário inválido");
            return;
    }

    const dadosEnviar = {
        endpoint: API_DETALHAR_CONTA_BANCARIA_PLANO_FINANCEIRO,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_conta_bancaria = objDados.result;

        const select_conta_bancaria = document.getElementById(idContaBancaria);
        select_conta_bancaria.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_conta_bancaria.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_conta;
            opt.text = item.nome_conta + ' - ' + item.nome_tipo_cc;

            if (id_conta_bancaria && item.id_conta == id_conta_bancaria) {
                opt.selected = true;
            }

            select_conta_bancaria.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarTipoPlanoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_PLANO_FINANCEIRO,
    };

    try {
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        // 1. A variável objDados É CRIADA AQUI dentro do try:
        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        // 2. Proteção contra o erro do forEach se result vier nulo/diferente
        const listar_tipo = Array.isArray(objDados.result) ? objDados.result : [];

        const select_tipo_mov_fin = document.getElementById("tipo_id_plano_financeiro");
        select_tipo_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        listar_tipo.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            select_tipo_mov_fin.appendChild(opt);
        });

        //AlternarTipo('tipo_id_plano_financeiro', 'div_fonte', 'div_categoria');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}

async function CarregarAlterarTipoPlanoFinanceiro(formId, id_tipo_mov) {

    let idTipoMov;

    switch (formId) {
        case "form_alterar_plano_financeiro":
            idTipoMov = "alterar_tipo_id_plano_financeiro";
            break;
        case "form_alterar_plano_financeiro_restrito":
            idTipoMov = "alterar_tipo_id_plano_financeiro_restrito";
            break;
        case "formRenegociarPlano":
            idTipoMov = "renegociar_tipo_id_plano_financeiro";
            break;
        default:
            console.error("Formulário inválido");
            return;
    }

    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_PLANO_FINANCEIRO,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_tipo = objDados.result;

        const select_tipo_mov_fin = document.getElementById(idTipoMov);
        select_tipo_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_mov && item.id_dominio_item == id_tipo_mov) {
                opt.selected = true;
            }

            select_tipo_mov_fin.appendChild(opt);
        });

        // Força a atualização do estado das divs após carregar o select
        //AlternarTipo('alterar_tipo_id_mov_financeira', 'alterar_div_fonte', 'alterar_div_categoria');

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarPacientePlanoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_PLANO_FINANCEIRO,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_paciente_mov_fin = objDados.result;

        const select_paciente_mov_fin = document.getElementById("paciente_id_plano_financeiro");
        select_paciente_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_pessoa;

            select_paciente_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarPessoaPlanoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_PLANO_FINANCEIRO,
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        console.log("Resposta Real da API:", objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listar_pessoa_mov_fin = objDados.result;

        const select_pessoa_mov_fin = document.getElementById("pessoa_id_plano_financeiro");
        select_pessoa_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_pessoa_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_pessoa_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAlterarPessoaPlanoFinanceiro(formId, id_pessoa) {

    let idPessoa;

    switch (formId) {
        case "form_alterar_plano_financeiro":
            idPessoa = "alterar_pessoa_id_plano_financeiro";
            break;

        case "form_alterar_plano_financeiro_restrito":
            idPessoa = "alterar_pessoa_id_plano_financeiro_restrito";
            break;

        case "formRenegociarPlano":
            idPessoa = "renegociar_pessoa_id_plano_financeiro";
            break;
        default:
            console.error("Formulário inválido");
            return;
    }

    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_PLANO_FINANCEIRO,
    }

    console.log(formId)
    console.log(id_pessoa)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_pessoa_mov_fin = objDados.result;

        const select_pessoa_mov_fin = document.getElementById(idPessoa);
        select_pessoa_mov_fin.innerHTML = "<option value=''>Selecione</option>";

        listar_pessoa_mov_fin.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            if (id_pessoa && item.id_pessoa == id_pessoa) {
                opt.selected = true;
            }

            select_pessoa_mov_fin.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}


// ----- modais plano financeiro

async function ConfirmarRenegociarPlanoFinanceiro() {
    if (!NotificarCampos('formRenegociarPlanoFinanceiro'))
        return;

    // Garante conversão segura para INT (se vier string vazia ou nulo, vira 0)
    const valorBruto = parseInt(transformarEmInteiro(PegarValor("reneg_valor_total_plano_financeiro")), 10) || 0;
    const valorDesconto = parseInt(transformarEmInteiro(PegarValor("renegociacao_valor_desconto_plano_financeiro")), 10) || 0;

    const dadosEnviar = {
        endpoint: API_RENEGOCIAR_PLANO_FINANCEIRO,
        id_plano_financeiro_antigo: parseInt(PegarValor("reneg_id_plano_antigo"), 10),
        paciente_id_plano_financeiro: parseInt(PegarValor("reneg_paciente_id_plano_financeiro"), 10),
        pessoa_id_mov_financeira: PegarValor("renegociar_pessoa_id_plano_financeiro") ? parseInt(PegarValor("renegociar_pessoa_id_plano_financeiro"), 10) : null,
        conta_id_mov_financeira: parseInt(PegarValor("renegociar_conta_id_plano_financeiro"), 10),
        tipo_movimentacao_id_mov_financeiro: parseInt(PegarValor("renegociar_tipo_id_plano_financeiro"), 10),
        valor_total_plano_financeiro: valorBruto,
        valor_desconto_plano_financeiro: valorDesconto, // Envia 0 se estiver em branco, evitando retorno -1
        qtd_parcelas_plano_financeiro: parseInt(PegarValor("reneg_qtd_parcelas_plano_financeiro"), 10),
        data_inicio_plano_financeiro: PegarValor("reneg_data_inicio_plano_financeiro")
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: 'post',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            $('#renegociar_plano_financeiro').modal('hide');
            LimparCamposFormulario('formRenegociarPlanoFinanceiro');
            CarregarPlanoFinanceiro();
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function ConfirmarCancelamentoPlanoFinanceiro(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CANCELAMENTO_PLANO_FINANCEIRO,

            id_plano_financeiro: PegarValor("canc_id_plano_financeiro"),
            motivo_cancelamento_mov_financeira: PegarValor("canc_motivo_cancelamento")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("cancelar_plano_financeiro");
                CarregarPlanoFinanceiro();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)

            } else {
                return -1
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}


async function ConfirmarRestaurarPlanoFinanceiro(formID) {
    if (NotificarCampos(formID)) {
        const dadosEnviar = {
            endpoint: API_RESTAURAR_PLANO_FINANCEIRO,

            id_plano_financeiro: parseInt(PegarValor('rest_id_plano_financeiro')),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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
                LimparNotificacoes(formID);
                FecharModal("restaurar_plano_financeiro");
                CarregarPlanoFinanceiro();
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

//#endregion


//#region FECHAMENTO_FINANCEIRO


async function CadastrarAlterarFechamentoFinanceiro(formID) {

    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_ALTERAR_FECHAMENTO_FINANCEIRO,

            ano_fechamento_financeiro: parseInt(PegarValor('')),
            mes_fechamento_financeiro: parseInt(PegarValor('')),

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

async function CarregarIndicadoresFechamentoFinanceiro(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CONSULTAR_RESUMO_FECHAMENTO_FINANCEIRO,

            ano_fechamento_financeiro: parseInt(PegarValor('ano_fechamento_financeiro')),
            mes_fechamento_financeiro: parseInt(PegarValor('mes_fechamento_financeiro')),

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

            if (objDados.status === "SUCESSO") {
                PreencherIndicadoresFechamentoFinanceiro(objDados.result)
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
}

async function ReabrirFechamentoFinanceiro(formID) {
    if (!NotificarCampos(formID)) return;

    
    const id = parseInt(PegarValor('id_fechamento_financeiro'));
    const motivo = PegarValor('motivo_reabertura_fechamento_financeiro');
    const senha = PegarValor('senha_reabertura_fechamento_financeiro');

    try {
        Load();

        const senhaValida = await VerificarSenhaUsuario(senha);
        if (!senhaValida) {
            Mensagem('Senha inválida.', COR_MSG_ERRO);
            return;
        }

        const dadosEnviar = {
            endpoint: API_REABRIR_FECHAMENTO_FINANCEIRO,

            id_fechamento_financeiro: id,
            motivo_reabertura_fechamento_financeiro: motivo,
        };

        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
            FecharModal('reabrir_periodo_fechamento_financeiro')
            CarregarHistoricoFechamentoFinanceiro();
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function CarregarHistoricoFechamentoFinanceiro() {

   // if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CARREGAR_FECHAMENTO_FINANCEIRO,
        }

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

            if (objDados.status == "SUCESSO") {
                RenderizarTabelaResumoFechamentoFinanceiro(objDados.result);
                //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
   // }
}


async function FiltrarFechamentoFinanceiro() {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_FILTRAR_FECHAMENTO_FINANCEIRO,

            ano_fechamento_financeiro: parseInt(PegarValor('')),
            mes_fechamento_financeiro: parseInt(PegarValor('')),

        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

//------- apoio ao cadastro fechamento financeiro

async function CarregarMesFechamentoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_MES_FECHAMENTO_FINANCEIRO,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_mes_fechamento_financeiro = objDados.result;

        const select_mes_fechamento_financeiro = document.getElementById("mes_fechamento_financeiro");
        select_mes_fechamento_financeiro.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_mes_fechamento_financeiro.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_mes_fechamento_financeiro.appendChild(opt);
        });


    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarAnoFechamentoFinanceiro() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_ANO_FECHAMENTO_FINANCEIRO,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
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

        const listar_ano_fechamento_financeiro = objDados.result;

        const select_ano_fechamento_financeiro = document.getElementById("ano_fechamento_financeiro");
        select_ano_fechamento_financeiro.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_ano_fechamento_financeiro.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_ano_fechamento_financeiro.appendChild(opt);
        });


    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function ListarLancamentosPagosNaoConciliados() {
    if (!NotificarCampos('form_periodo_fechamento_financeiro')) return;

    const dadosEnviar = {
        endpoint: API_LISTAR_LANCAMENTOS_PAGOS_NAO_CONCILIADOS_FECHAMENTO_FINANCEIRO,
        ano_fechamento_financeiro: parseInt(PegarValor('ano_fechamento_financeiro')),
        mes_fechamento_financeiro: parseInt(PegarValor('mes_fechamento_financeiro')),
    };

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.status === "SUCESSO") {
            RenderizarListaNaoConciliadosFechamentoFinanceiro(objDados.result || []);
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }
}

async function ListarTitulosAbertoVencido() {
    if (!NotificarCampos('form_periodo_fechamento_financeiro')) return;

    const dadosEnviar = {
        endpoint: API_LISTAR_TITULOS_ABERTO_VENCIDO_FECHAMENTO_FINANCEIRO,
        ano_fechamento_financeiro: parseInt(PegarValor('ano_fechamento_financeiro')),
        mes_fechamento_financeiro: parseInt(PegarValor('mes_fechamento_financeiro')),
    };

    try {
        //Load();
        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.status === "SUCESSO") {
            RenderizarListaEmAbertoFechamentoFinanceiro(objDados.result || []);
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }
}




async function EfetuarFechamento(formID) {
    if (!NotificarCampos(formID)) return;

    const mes = parseInt(PegarValor('fechar_mes_fechamento_financeiro'));
    const ano = parseInt(PegarValor('fechar_ano_fechamento_financeiro'));
    const senha = PegarValor('senha_fechamento_financeiro');

    try {
        Load();

        // 1) valida a senha antes de qualquer coisa
        const senhaValida = await VerificarSenhaUsuario(senha);
        if (!senhaValida) {
            Mensagem('Senha inválida.', COR_MSG_ERRO);
            return;
        }

        // 2) senha ok, efetua o fechamento de verdade
        const dadosEnviar = {
            endpoint: API_CADASTRAR_ALTERAR_FECHAMENTO_FINANCEIRO,
            ano_fechamento_financeiro: ano,
            mes_fechamento_financeiro: mes,
        };

        const response = await fetch(BASE_URL_API_FINANCEIRO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
            $('#validar_senha_fechamento_financeiro').modal('hide');
            CarregarIndicadoresFechamentoFinanceiro('form_periodo_fechamento_financeiro'); // recarrega já mostrando fechado
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

// separada porque vai ser reaproveitada na reabertura também
async function VerificarSenhaUsuario(senha) {
    const dadosEnviar = {
        endpoint: API_VERIFICAR_SENHA, // <- me confirma o nome real dessa constante
        senha_digitada: senha,
    };

    const response = await fetch(BASE_URL_API_USUARIO(), { // <- me confirma se é essa a função/base_url certa
        method: "post",
        headers: HEADER_COM_AUTENTICACAO(),
        body: JSON.stringify(dadosEnviar)
    });

    if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

    const objDados = await response.json();

    if (objDados == NAO_AUTORIZADO) { Sair(); return false; }

    return objDados.result == 1;
}




//#endregion