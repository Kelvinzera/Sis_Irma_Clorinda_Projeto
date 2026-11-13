

//---CRUD DE USUARIO

async function CadastrarUsuario(formID) {

    if (NotificarCamposAsync(formID)) {
        const dadosEnviar = {
            endpoint: API_CADASTRAR_USUARIO,

            tipo_usuario: PegarValor("tipo_usuario"),

            nome_usuario: PegarValor("nome_usuario"),
            telefone_usuario: PegarValor("telefone_usuario"),
            cpf_cnpj_usuario: PegarValor("cpf_cnpj_usuario"),
            email_usuario: PegarValor("email_usuario"),

            rua: PegarValor("rua"),
            bairro: PegarValor("bairro"),
            cep: PegarValor("cep"),

            estado: PegarValor("estado"),
            cidade: PegarValor("cidade"),

        }

        try {
            Load();
            const response = await fetch(BASE_URL_API_USUARIO(), {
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

            if (objDados.result == 1) {
                LimparCamposFormulario(formID);
                FiltrarUsuario();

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

async function AlterarUsuario(formID) {

    if (NotificarCamposAsync(formID)) {
        const dadosEnviar = {
            endpoint: API_ALTERAR_USUARIO,

            alterar_tipo_usuario: PegarValor("alterar_tipo_usuario"),

            alterar_nome_usuario: PegarValor("alterar_nome_usuario"),
            alterar_telefone_usuario: PegarValor("alterar_telefone_usuario"),
            alterar_cpf_cnpj_usuario: PegarValor("alterar_cpf_cnpj_usuario"),
            alterar_email_usuario: PegarValor("alterar_email_usuario"),

            rua: PegarValor("rua_modal"),
            bairro: PegarValor("bairro_modal"),
            cep: PegarValor("cep_modal"),

            estado: PegarValor("estado_modal"),
            cidade: PegarValor("cidade_modal"),

            id_usuario: PegarValor("id_alterar_usuario"),

        }

        try {
            Load();
            const response = await fetch(BASE_URL_API_USUARIO(), {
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

            if (objDados.result == 1) {
                FiltrarUsuario();
                FecharModal("alterar_usuario");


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

async function FiltrarUsuario() {
    let nome = document.getElementById("filtro_nome_usuario").value;

    console.log(nome);

    const dadosEnviar = {
        endpoint: API_FILTRAR_USUARIO,
        nome_filtro_usuario: nome,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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

            RenderizarTabelaUsuario(objDados.result);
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

async function AlterarStatusUsuario(id_usuario, status_atual) {
    // Calcula o novo status com base no status_atual
    //const novo_status = (status_atual === SITUACAO_ATIVO) ? SITUACAO_INATIVO : SITUACAO_ATIVO;

    // Dados que serão enviados para a API
    const dadosEnviar = {
        endpoint: API_ALTERAR_STATUS_USUARIO,
        id_usuario: id_usuario,
        status_usuario: status_atual,
    };

    try {

        // Load();

        const response = await fetch(BASE_URL_API_USUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });


        if (!response.ok) {
            throw new Error(MSG_ERRO_CALL_API);
        }

        // Converte a resposta JSON para um objeto JavaScript
        const objDados = await response.json();

        console.log(objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
            FiltrarUsuario();

        } else {

            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        // Opcional: Se você tiver uma função para remover o indicador de carregamento
        // RemoverLoad();
    }
}

// Função DetalharUsuario com logs adicionais
async function DetalharUsuario(id_usuario) {
    if (id_usuario !== '') {
        const dadosEnviar = {
            endpoint: API_DETALHAR_USUARIO,
            id_usuario: id_usuario,
        };

        try {
            Load();

            const response = await fetch(BASE_URL_API_USUARIO(), {
                method: "POST",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok) {
                throw new Error(MSG_ERRO_CALL_API);
            }

            const objDados = await response.json();
            const usuario = objDados.result;

            // Preencher os campos gerais do usuário
            SetarCampoValor("id_usuario", usuario.id_usuario);
            SetarCampoValor("tipo_usuario", usuario.tipo_usuario);

            SetarCampoValor("id_tipo_transporte", usuario.id_tipo_transporte);
            SetarCampoValor("id_tipo_destino", usuario.id_tipo_destino);

            SetarCampoValor("nome_usuario", usuario.nome_usuario);
            SetarCampoValor("telefone_usuario", usuario.telefone_usuario);
            SetarCampoValor("cpf_cnpj_usuario", usuario.cpf_cnpj_usuario);
            SetarCampoValor("email_usuario", usuario.email_usuario);

            // Controlar a visibilidade das divs
            MostrarElemento("divUsuarioFuncionario", false);
            MostrarElemento("divUsuarioTransporte", false);
            MostrarElemento("divUsuarioDestino", false);

            // Preencher campos específicos e selecionar SELECTs
            switch (usuario.tipo_usuario) {
                case USUARIO_FUNCIONARIO:
                    MostrarElemento("divUsuarioFuncionario", true);
                    SetarCampoValor("identificacao_funcionario", usuario.identificacao_funcionario);
                    break;

                case USUARIO_TRANSPORTE:
                    MostrarElemento("divUsuarioTransporte", true);
                    SetarCampoValor("identificacao_transporte", usuario.identificacao_transporte);

                    await CarregarTipoTransporteAlterar(usuario.id_tipo_transporte);
                    break;

                case USUARIO_DESTINO:
                    MostrarElemento("divUsuarioDestino", true);
                    SetarCampoValor("identificacao_destino", usuario.identificacao_destino);

                    await CarregarTipoDestinoAlterar(usuario.id_tipo_destino);
                    break;

                default:
                    break;
            }

            // Preencher os campos de endereço
            SetarCampoValor("cep", usuario.cep);
            SetarCampoValor("rua", usuario.rua_endereco);
            SetarCampoValor("bairro", usuario.bairro_endereco);
            SetarCampoValor("estado", usuario.sigla_estado);
            SetarCampoValor("cidade", usuario.cidade);

        } catch (error) {
            console.error("Erro em DetalharUsuario:", error);
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

// --- apoio ao cadastro

async function CarregarTipoUsuario() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_USUARIO
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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

        const lista_tipo_usuario = objDados.result;

        //Constroi a estrutura da option dentro da select da pg para receeber o objDados 
        const select_tipo_usuario = document.getElementById("tipo_usuario");
        select_tipo_usuario.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        lista_tipo_usuario.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_tipo_usuario.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarTipoUsuario(id_tipo_usuario) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TIPO_USUARIO
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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

        const listar_tipo_usuario = objDados.result;

        const select_tipo_usuario = document.getElementById("alterar_tipo_usuario");
        select_tipo_usuario.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_tipo_usuario.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_tipo_usuario && item.id_dominio_item == id_tipo_usuario) {
                opt.selected = true;
            }

            select_tipo_usuario.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function VerificarEmailDuplicado(input) {

    // 1. Extrai o valor do texto se foi passado 'this', ou usa o valor diretamente se foi 'this.value'
    const emailTexto = (typeof input === 'object' && input !== null) ? input.value : input;

    // 2. Valida se está preenchido e se o formato do e-mail é válido
    if (!emailTexto || !validarEmail(emailTexto)) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_EMAIL_DUPLICADO,
        email_usuario: emailTexto
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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

        // Se result é true (1), significa que O E-MAIL JÁ EXISTE NO BANCO (Duplicado)
        if (objDados.result) {
            // Exibe mensagem de aviso/erro informando que o e-mail já está em uso
            MostrarMensagem(-6); // ou Mensagem("E-mail já cadastrado!", COR_MSG_ERRO);

            // Limpa o campo para o usuário digitar outro
            if (typeof input === 'object') {
                $(input).val('');
            } else {
                $("#email").val('');
            }

        } else {
            // Se result é false, o e-mail está livre para cadastro!
            // Opcional: Se não quiser exibir nenhuma mensagem quando estiver tudo ok, basta remover este bloco/mensagem.
            Mensagem("E-mail disponível!", COR_MSG_SUCESSO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

//---  senhas

async function VerificarSenhaAtual() {

    const dadosEnviar = {
        endpoint: API_VERIFICAR_SENHA,
        senha_digitada: PegarValor('senha_usuario')
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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

        // 1. Verifica primeiro se a API retornou erro de senha (-1)
        if (objDados == -1 || objDados.result == -1) {
            Mensagem("A senha atual informada está incorreta.", COR_MSG_ERRO); // Exibe o erro
            return; // Interrompe a função aqui, impedindo que o resto do código rode
        }

        if (objDados.result) {
            // SUCESSO: Esconde a verificação de senha e mostra os campos de nova senha
            document.getElementById('formSenhaAtual').classList.add('d-none');
            document.getElementById('formNovaSenha').classList.remove('d-none');

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO); // Caso a senha atual esteja errada
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function MudarSenha() {

    // Ajustado para capturar os IDs corretos do HTML ('novaSenha' e 'repSenha')
    const novaSenha = PegarValor('novaSenha');
    const repSenha = PegarValor('repSenha');

    if (novaSenha !== repSenha) {
        Mensagem("As senhas não coincidem!", COR_MSG_ERRO); // Informe o erro na tela
        return;
    }

    const dadosEnviar = {
        endpoint: API_ALTERAR_SENHA,
        nova_senha: novaSenha
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_USUARIO(), {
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
            // SUCESSO na alteração de senha
            Mensagem("Senha alterada com sucesso!", /* Use sua cor de sucesso aqui, ex: COR_MSG_SUCESSO */ "green");

            // Opcional: Resetar a tela para o estado inicial
            document.getElementById('senha_usuario').value = '';
            document.getElementById('novaSenha').value = '';
            document.getElementById('repSenha').value = '';
            document.getElementById('formNovaSenha').classList.add('d-none');
            document.getElementById('formSenhaAtual').classList.remove('d-none');

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

//---  login e senhas (logar, recuperar senha e recuperar senha por e-mail)

async function Logar(formID) {

    if (await NotificarCamposAsync(formID)) {
        // Substitua 'id_do_campo_cpf' e 'id_do_campo_senha' pelos IDs reais do seu HTML
        const dadosEnviar = {
            endpoint: API_VALIDAR_LOGIN,
            login: PegarValor('login_usuario'),
            senha: PegarValor('senha_usuario')
        };

        try {
            //Load();
            const response = await fetch(BASE_URL_API_USUARIO(), {
                method: "post",
                // IMPORTANTE: Como o usuário ainda está logando, ele não tem o token.
                // Se HEADER_COM_AUTENTICACAO() enviar um token, pode dar erro. 
                // Use o seu header sem autenticação aqui, se tiver um (ex: HEADER_PADRAO() ou HEADER_SEM_AUTENTICACAO())
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok)
                throw new Error(MSG_ERRO_CALL_API);

            // O PHP retorna o Token (sucesso) ou -7 (erro)
            const objDados = await response.json();
            console.log(objDados);

            // 1. Verifica se a API retornou -7 (Login/Senha incorretos, conforme seu PHP)
            if (objDados == -7 || objDados.result == -7) {
                Mensagem("CPF ou senha incorretos.", COR_MSG_ERRO);
                return; // Interrompe a execução
            }

            // 2. Se não retornou erro e tem algum dado, significa que logou e gerou o token!
            if (objDados != "" && objDados != null) {

                Mensagem("Acesso realizado com sucesso!", /* Use sua cor de sucesso aqui, ex: COR_MSG_SUCESSO */ "green");
                // AQUI VOCÊ DEVE SALVAR O TOKEN NO NAVEGADOR ANTES DE REDIRECIONAR!
                // Exemplo (descomente se for usar localStorage):
                // localStorage.setItem('token_usuario', objDados);
                // ou se tiver uma função própria: SalvarToken(objDados);

                // Redireciona para o painel
                window.location.href = BASE_PATH_VIEW_ADM() + "painel_geral.php";

            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO);
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);

        } finally {
            //RemoverLoad();
        }
    }
}

// 1. Solicitar Recuperação de Senha (Envio do E-mail + Redirecionamento)
async function SolicitarRecuperacao(formID) {
    if (!NotificarCamposAsync(formID)) return;

    const dadosEnviar = {
        endpoint: API_SOLICITAR_RECUPERACAO,
        email_usuario: PegarValor('email_recuperacao')
    };

    try {
        const response = await fetch(BASE_URL_API_USUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        const res = objDados.result ?? objDados;

        if (res == 1) {
            LimparCamposFormulario(formID)
            Mensagem("E-mail de recuperação enviado com sucesso!", COR_MSG_SUCESSO);

        } else if (res == -1) {
            Mensagem("Preencha o campo de e-mail.", COR_MSG_ERRO);
        } else if (res == -2) {
            Mensagem("E-mail não encontrado em nosso sistema.", COR_MSG_ERRO);
        } else {
            Mensagem("Erro ao enviar e-mail de recuperação.", COR_MSG_ERRO);
        }
    } catch (error) {
        Mensagem(error.message || "Erro de conexão.", COR_MSG_ERRO);
    }
}

// 2. Valida Token da URL ao carregar a página
async function ValidarTokenAoCarregar() {

    const urlParams = new URLSearchParams(window.location.search);
    const tokenURL = urlParams.get('token');

    if (!tokenURL) {
        Mensagem("Link de recuperação inválido ou ausente.", COR_MSG_ERRO);
        BloquearFormulario();
        return;
    }

    const dadosEnviar = {
        endpoint: API_VALIDAR_TOKEN,
        token_recuperacao_usuario: tokenURL
    };

    try {
        const response = await fetch(BASE_URL_API_USUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        const res = objDados.result ?? objDados;

        const eValido = (typeof res === 'object' && res?.id_usuario) || res > 0;

        if (!eValido) {
            Mensagem("Este link de recuperação expirou ou é inválido.", COR_MSG_ERRO);
            BloquearFormulario();
        }
    } catch (error) {
        Mensagem("Erro ao validar o link de recuperação.", COR_MSG_ERRO);
        BloquearFormulario();
    }
}

// 3. Redefinir a Senha (Grava no Banco + Redirecionamento)
async function RedefinirSenha(formID) {
    if (await NotificarCamposAsync(formID)) {

        const urlParams = new URLSearchParams(window.location.search);
        const tokenURL = urlParams.get('token');

        if (!tokenURL) {
            Mensagem("Link de recuperação inválido.", COR_MSG_ERRO);
            return;
        }

        const dadosEnviar = {
            endpoint: API_REDEFINIR_SENHA,
            token_recuperacao_usuario: tokenURL,
            senha_usuario: PegarValor('nova_senha'),
            rep_senha_usuario: PegarValor('rep_nova_senha')
        };

        try {
            const response = await fetch(BASE_URL_API_USUARIO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();
            const res = objDados.result ?? objDados;

            if (res == 1) {
                Mensagem("Senha alterada com sucesso! ", COR_MSG_SUCESSO);

                setTimeout(() => {
                    window.location.href = "login.php";
                }, 2000);

            } else if (res == -1) {
                Mensagem("Preencha todos os campos de senha.", COR_MSG_ERRO);
            } else if (res == -2) {
                Mensagem("As senhas digitadas não coincidem.", COR_MSG_ERRO);
            } else if (res == -4) {
                Mensagem("Este link de recuperação expirou ou já foi utilizado.", COR_MSG_ERRO);
            } else {
                Mensagem("Erro ao redefinir a senha.", COR_MSG_ERRO);
            }
        } catch (error) {
            Mensagem(error.message || "Erro de conexão.", COR_MSG_ERRO);
        }
    }
}