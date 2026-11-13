
//Requisições para CRUD

async function CadastrarPessoa(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_PESSOA,

            nome_pessoa: PegarValor("nome_pessoa"),
            email_pessoa: PegarValor("email_pessoa"),
            data_nascimento_pessoa: PegarValor("data_nascimento_pessoa"),
            cpf_cnpj_pessoa: PegarValor("cpf_cnpj_pessoa"),
            rg_pessoa: PegarValor("rg_pessoa"),
            telefone_pessoa: PegarValor("telefone_pessoa"),
            sexo_pessoa_id_pessoa: PegarValor("sexo_pessoa_id_pessoa"),
            tipo_pessoa_id_pessoa: PegarValor("tipo_pessoa_id_pessoa"),
            profissao_pessoa_id_pessoa: PegarValor("profissao_pessoa_id_pessoa"),
            identificacao: PegarValor("identificacao"),

            cep: PegarValor("cep"),
            rua: PegarValor("rua"),
            bairro: PegarValor("bairro"),
            estado: PegarValor("estado"),
            cidade: PegarValor("cidade")
        }

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_PESSOA(), {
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
                voltarPg("consultar_pessoa");
                CarregarPessoa();
                //LimparCamposFormulario("formConta");
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
            console.error(error)

        } finally {
            RemoverLoad();
        }
    }
}

async function CarregarPessoa() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_PESSOA,

        tipo_pessoa: ID_TIPO_PESSOA,    
        sexo_pessoa: ID_SEXO_PESSOA,
        profissao_pessoa: ID_PROFISSAO_PESSOA 
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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
            RenderizarTabelaPessoa(objDados.result);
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

async function AlterarPessoa(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_PESSOA,

            id_pessoa: PegarValor("id_alterar_pessoa"),
            
            nome_pessoa: PegarValor("alterar_nome_pessoa"),
            email_pessoa: PegarValor("alterar_email_pessoa"),
            data_nascimento_pessoa: PegarValor("alterar_data_nascimento_pessoa"),
            cpf_cnpj_pessoa: PegarValor("alterar_cpf_cnpj_pessoa"),
            rg_pessoa: PegarValor("alterar_rg_pessoa"),
            telefone_pessoa: PegarValor("alterar_telefone_pessoa"),
            identificacao: PegarValor("alterar_identificacao"),

            sexo_pessoa_id_pessoa: PegarValor("alterar_sexo_pessoa_id_pessoa"),
            tipo_pessoa_id_pessoa: PegarValor("alterar_tipo_pessoa_id_pessoa"),
            profissao_pessoa_id_pessoa: PegarValor("alterar_profissao_pessoa_id_pessoa"),

            cep: PegarValor("cep_modal"),
            rua: PegarValor("rua_modal"),
            bairro: PegarValor("bairro_modal"),
            estado: PegarValor("estado_modal"),
            cidade: PegarValor("cidade_modal")
        }

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_PESSOA(), {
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
                FecharModal("alterar_pessoa");
                CarregarPessoa();
                //LimparCamposFormulario("formConta");
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
            console.error(error)

        } finally {
            RemoverLoad();
        }
    }
}

async function ExcluirPessoa() {


    const dadosEnviar = {
        endpoint: API_EXCLUIR_PESSOA,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_excluir_pessoa: parseInt(document.getElementById("id_excluir_pessoa").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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
            FecharModal("excluir_pessoa");
            CarregarPessoa();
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

async function FiltrarPessoa() {
    let nomePessoa = document.getElementById("filtrar_pessoa").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomePessoa.trim() === "") {
        CarregarPessoa();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomePessoa.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_PESSOA,
    
        filtrar_pessoa: PegarValor("filtrar_pessoa")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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
            RenderizarTabelaPessoa(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaPessoa(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

//---------REQUISIÇÕES DE APOIO AO CRUD

async function VerificarNomePessoa(form) {
    
    const campoInputNome = form ==='formAltPessoa' ? "alterar_nome_pessoa" : "nome_pessoa";
    const campoBotao = form ==='formAltPessoa' ? "btn_alterar_pessoa" : "btn_salvar_pessoa";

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
        endpoint: API_VERIFICAR_NOME_PESSOA,
        nome_pessoa: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

async function CarregarSexoPessoa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SEXO_PESSOA,

        id_sexo_pessoa: ID_SEXO_PESSOA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const lista_sexo_pessoa = objDados.result;

        const select_sexo_pessoa = document.getElementById("sexo_pessoa_id_pessoa");
        select_sexo_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        lista_sexo_pessoa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_sexo_pessoa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarSexoPessoa(id_sexo_pessoa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SEXO_PESSOA,

        id_sexo_pessoa: ID_SEXO_PESSOA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const listar_sexo_pessoa = objDados.result;

        const select_sexo_pessoa = document.getElementById("alterar_sexo_pessoa_id_pessoa");
        select_sexo_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_sexo_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_sexo_pessoa && item.id_dominio_item == id_sexo_pessoa) {
                opt.selected = true;
            }

            select_sexo_pessoa.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarTipoPessoa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_PESSOA,

        id_tipo_pessoa: ID_TIPO_PESSOA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const lista_tipo_pessoa = objDados.result;

        //Constroi a estrutura da option dentro da select da pg para receeber o objDados 
        const select_tipo_pessoa = document.getElementById("tipo_pessoa_id_pessoa");
        select_tipo_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        lista_tipo_pessoa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_pessoa.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoPessoa(id_tipo_pessoa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_PESSOA,

        id_tipo_pessoa: ID_TIPO_PESSOA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const listar_tipo_pessoa = objDados.result;

        const select_tipo_pessoa = document.getElementById("alterar_tipo_pessoa_id_pessoa");
        select_tipo_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_pessoa && item.id_dominio_item == id_tipo_pessoa) {
                opt.selected = true;
            }

            select_tipo_pessoa.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarProfissaoPessoa() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PROFISSAO_PESSOA,

        id_profissao_pessoa: ID_PROFISSAO_PESSOA,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const lista_profissao_pessoa = objDados.result;

        //Constroi a estrutura da option dentro da select da pg para receeber o objDados 
        const select_profissao_pessoa = document.getElementById("profissao_pessoa_id_pessoa");
        select_profissao_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        lista_profissao_pessoa.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_profissao_pessoa.appendChild(opt);
        });

    } catch (error) {
        console.error("Erro capturado detalhado:", error);
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarProfissaoPessoa(id_profissao_pessoa) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PROFISSAO_PESSOA,

        id_profissao_pessoa: ID_PROFISSAO_PESSOA,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PESSOA(), {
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

        const listar_profissao_pessoa = objDados.result;

        const select_profissao_pessoa = document.getElementById("alterar_profissao_pessoa_id_pessoa");
        select_profissao_pessoa.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_profissao_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_profissao_pessoa && item.id_dominio_item == id_profissao_pessoa) {
                opt.selected = true;
            }

            select_profissao_pessoa.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}
