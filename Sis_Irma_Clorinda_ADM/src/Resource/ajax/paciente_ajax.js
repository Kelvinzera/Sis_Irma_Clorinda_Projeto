
//-------- PACIENTE

async function CadastrarPaciente(formID) {

    /*Teste ótimo para encontrar ids que não batem
    // COLE ESTE BLOCO AQUI PARA DESCOBRIR O ERRO
    const idsParaTestar = [
        "pessoa_id_paciente", 
        "data_entrada_paciente", 
        "data_saida_paciente", 
        "status_id_paciente", 
        "obs_paciente", 
        "pessoa_responsavel_id_paciente"
    ];

    idsParaTestar.forEach(id => {
        if (!document.getElementById(id)) {
            console.error("ATENÇÃO: O ID '" + id + "' não foi encontrado no HTML!");
        }
    });
    // Fim do bloco de teste
    */

    if (NotificarCampos(formID)) {

        const dataSaidaPaciente = PegarValor("data_saida_paciente") ? PegarValor("data_saida_paciente") : null;

        const dadosEnviar = {
            endpoint: API_CADASTRAR_PACIENTE,

            pessoa_id_paciente: PegarValor("pessoa_id_paciente"),
            data_entrada_paciente: PegarValor("data_entrada_paciente"),
            data_saida_paciente: dataSaidaPaciente,
            status_id_paciente: PegarValor("status_id_paciente"),
            obs_paciente: PegarValor("obs_paciente"),
            pessoa_responsavel_id_paciente: PegarValor("pessoa_responsavel_id_paciente"),
        };

        console.log("chagou" + dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_PACIENTE(), {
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
                CarregarPaciente();
                DetalharPacienteNaocadastrado();
                LimparCamposFormulario("formPaciente");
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

async function CarregarPaciente() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_PACIENTE
    };

    //console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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
            RenderizarTabelaPaciente(objDados.result);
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

async function AlterarPaciente(formID) {

    /* Teste ótimo para encontrar ids que não batem
     const idsParaTestar = [
        "alterar_pessoa_id_paciente", 
        "alterar_data_entrada_paciente", 
        "alterar_data_saida_paciente", 
        "alterar_status_id_paciente", 
        "alterar_obs_paciente", 
        "alterar_pessoa_responsavel_id_paciente"
    ];

    idsParaTestar.forEach(id => {
        if (!document.getElementById(id)) {
            console.error("ATENÇÃO: O ID '" + id + "' não foi encontrado no HTML!");
        }
    });
    */

    if (NotificarCampos(formID)) {

        const dataSaidaPaciente = PegarValor("alterar_data_saida_paciente") ? PegarValor("alterar_data_saida_paciente") : null;

        const dadosEnviar = {
            endpoint: API_ALTERAR_PACIENTE,

            alterar_data_entrada_paciente: PegarValor("alterar_data_entrada_paciente"),
            alterar_data_saida_paciente: dataSaidaPaciente,
            alterar_status_id_paciente: PegarValor("alterar_status_id_paciente"),
            alterar_obs_paciente: PegarValor("alterar_obs_paciente"),
            alterar_pessoa_responsavel_id_paciente: PegarValor("alterar_pessoa_responsavel_id_paciente"),

            alterar_pessoa_id_paciente: PegarValor("id_alterar_paciente"),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_PACIENTE(), {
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
                FecharModal("alterar_paciente");
                CarregarPaciente();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
                console.error()
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function ExcluirPaciente() {

    const dadosEnviar = {
        endpoint: API_EXCLUIR_PACIENTE,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        pessoa_id_paciente: parseInt(document.getElementById("id_excluir_paciente").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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
            FecharModal("excluir_paciente");
            DetalharPacienteNaocadastrado();
            CarregarPaciente();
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

async function FiltrarPaciente() {
    let nomePaciente = document.getElementById("filtrar_alimento").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomePaciente.trim() === "") {
        CarregarPaciente();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomePaciente.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_PACIENTE,

        status_id_paciente: PegarValor("filtrar_alimento"),
        nome_paciente: PegarValor("filtrar_alimento"),
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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
            RenderizarTabelaPaciente(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaPaciente(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro

async function DetalharPacienteNaocadastrado() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PACIENTE_NAO_CADASTRADO,

        tipo_pessoa: ITEM_PESSOA_TIPO_PACIENTE,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_paciente = objDados.result;

        const select_paciente = document.getElementById("pessoa_id_paciente");
        select_paciente.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_paciente.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function DetalharStatusPaciente() {

    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_PACIENTE
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_status_paciente = objDados.result;

        const select_status_paciente = document.getElementById("status_id_paciente");
        select_status_paciente.innerHTML = "<option value=''>Selecione</option>";


        listar_status_paciente.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_status_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function DetalharAlterarStatusPaciente(idStatus) {

    const dadosEnviar = {
        endpoint: API_DETALHAR_STATUS_PACIENTE
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_status_paciente = objDados.result;

        const select_status_paciente = document.getElementById("alterar_status_id_paciente");
        select_status_paciente.innerHTML = "<option value=''>Selecione</option>";

        listar_status_paciente.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (idStatus && item.id_dominio_item == idStatus) {
                opt.selected = true;
            }

            select_status_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}


async function DetalharPessoaResponsavelPaciente() {

    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_RESPONSAVEL_PACIENTE,

        pessoa_responsavel_id_paciente: ITEM_PESSOA_TIPO_RESPONSAVEL,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_pessoa_responsavel_paciente = objDados.result;

        const select_pessoa_responsavel_paciente = document.getElementById("pessoa_responsavel_id_paciente");
        select_pessoa_responsavel_paciente.innerHTML = "<option value=''>Selecione</option>";


        listar_pessoa_responsavel_paciente.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            select_pessoa_responsavel_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function DetalharAlterarPessoaResponsavelPaciente(idPessoaResponsavel) {

    console.log("id pessoa resp:" + idPessoaResponsavel)

    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_RESPONSAVEL_PACIENTE,

        pessoa_responsavel_id_paciente: ITEM_PESSOA_TIPO_RESPONSAVEL,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_pessoa_responsavel_paciente = objDados.result;

        const select_pessoa_responsavel_paciente = document.getElementById("alterar_pessoa_responsavel_id_paciente");
        select_pessoa_responsavel_paciente.innerHTML = "<option value=''>Selecione</option>";


        listar_pessoa_responsavel_paciente.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            if (idPessoaResponsavel && item.id_pessoa == idPessoaResponsavel) {
                opt.selected = true;
            }

            select_pessoa_responsavel_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}
