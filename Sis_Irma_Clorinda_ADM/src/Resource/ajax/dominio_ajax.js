

//#region DOMÍNIO
async function CadastrarDominio(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_DOMINIO,

            modulo_dominio: PegarValor("modulo_dominio"),
            descricao_dominio: PegarValor("descricao_dominio")
        };

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                CarregarDominio();
                LimparCamposFormulario("formID");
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

async function CarregarDominio() {

    const dadosEnviar = {
        endpoint: API_CARREGAR_DOMINIO
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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
            RenderizarTabelaDominio(objDados.result);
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

async function AlterarDominio(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_DOMINIO,

            id_dominio: PegarValor("id_alterar_dominio"),
            modulo_dominio: PegarValor("modulo_dominio_modal"),
            descricao_dominio: PegarValor("descricao_dominio_modal")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                FecharModal("alterar_dominio");
                CarregarDominio();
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

async function ExcluirDominio(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_EXCLUIR_DOMINIO,

            /*esse processo abaixo é para que o valor vá como inteiro para a API, 
            e não como uma strig, por causa das "aspas".*/
            id_dominio: parseInt(document.getElementById("id_excluir_dominio").value),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                FecharModal("excluir_dominio");
                CarregarDominio();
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
}

async function FiltrarDominio() {
    let nomeDominio = document.getElementById("modulo_pesquisa").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeDominio.trim() === "") {
        CarregarDominio();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeDominio.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_DOMINIO,
        filtro_usuario: nomeDominio,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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
            RenderizarTabelaDominio(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaDominio(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function VerificarModuloDominio(form) {

    const campoInputNome = form ==='formAltDom' ? "modulo_dominio_modal" : "modulo_dominio";
    const campoBotao = form ==='formAltDom' ? "btn_alterar_dominio" : "btn_salvar_dominio";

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
        endpoint: API_VERIFICAR_MODULO_DOMINIO,
        modulo_dominio: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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


//#region DOMÍNIO GRUPO
async function CadastrarDominioGrupo(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_DOMINIO_GRUPO,

            id_dominio: PegarValor("id_modulo_pai"),
            nome_dominio_grupo: PegarValor("nome_dominio_grupo"),
            descricao_dominio_grupo: PegarValor("descricao_dominio_grupo"),
        };

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                LimparCamposFormulario("formLimpar");
                CarregarDominioGrupo()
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

async function CarregarDominioGrupo() {

    const dadosEnviar = {
        endpoint: API_CARREGAR_DOMINIO_GRUPO,

        id_dominio_grupo: PegarValor("id_modulo_pai"),

    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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

        console.log(objDados)

        if (objDados.status === "SUCESSO") {

            RenderizarTabelaDominioGrupo(objDados.result);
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

async function AlterarDominioGrupo(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_DOMINIO_GRUPO,

            id_dominio_grupo: PegarValor("id_alterar_dominio_grupo"),
            nome_dominio_grupo: PegarValor("modulo_dominio_grupo_modal"),
            descricao_dominio_grupo: PegarValor("descricao_dominio_grupo_modal")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                //LimparCamposFormulario()
                FecharModal("alterar_dominio_grupo");
                $("#gerenciar_grupo_dominio").modal("show");
                CarregarDominioGrupo();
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

async function ExcluirDominioGrupo(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_EXCLUIR_DOMINIO_GRUPO,

            /*esse processo abaixo é para que o valor vá como inteiro para a API, 
            e não como uma strig, por causa das "aspas".*/
            id_dominio_grupo: parseInt(document.getElementById("id_excluir_dominio_grupo").value),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                FecharModal("excluir_dominio_grupo");

                $("#gerenciar_grupo_dominio").modal("show");

                CarregarDominioGrupo();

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
}

async function VerificarNomeDominioGrupo(form) {

    const campoInputNome = form ==='formAltGrupo' ? "modulo_dominio_grupo_modal" : "modulo_dominio";
    const campoBotao = form ==='formAltGrupo' ? "btn_alterar_dominio" : "btn_salvar_dominio";

    const inputNome = document.getElementById("nome_dominio_grupo");
    const btnInventario = document.getElementById("btn_salvar_grupo");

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
        endpoint: API_VERIFICAR_NOME_DOMINIO_GRUPO,
        nome_dominio_grupo: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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

        validarNome(flagEncontrado, 'nome_dominio_grupo', 'btn_salvar_grupo')

        console.log(flagEncontrado)
        
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

//#endregion


//#region DOMÍNIO GRUPO ITEM

async function CadastrarDominioGrupoItem(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_DOMINIO_GRUPO_ITEM,

            id_dominio_valor: PegarValor("id_grupo_pai"),
            nome_dominio_grupo_valor: PegarValor("nome_dominio_grupo_valor"),
            descricao_dominio_grupo_valor: PegarValor("descricao_dominio_grupo_valor"),
        };

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                LimparNotificacoesAsync("formLimpar");
                CarregarDominioGrupoItem()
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

async function CarregarDominioGrupoItem() {

    const dadosEnviar = {
        endpoint: API_CARREGAR_DOMINIO_GRUPO_ITEM,

        id_dominio_item: PegarValor("id_grupo_pai"),

    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_DOMINIO(), {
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

        console.log(objDados)

        if (objDados.status === "SUCESSO") {

            RenderizarTabelaDominioGrupoItem(objDados.result);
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

async function AlterarDominioGrupoItem(formID) {
    if (NotificarCampos(formID)) {

        console.log("cheguei aqui")

        const dadosEnviar = {
            endpoint: API_ALTERAR_DOMINIO_GRUPO_ITEM,

            id_dominio_item: PegarValor("id_alterar_dominio_grupo_item"),
            nome_dominio_grupo_item: PegarValor("modulo_dominio_grupo_item_modal"),
            descricao_dominio_grupo_item: PegarValor("descricao_dominio_grupo_item_modal")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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

                FecharModal("alterar_dominio_grupo_item");

                $("#gerenciar_grupo_dominio_valor").modal("show");

                CarregarDominioGrupoItem();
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

async function ExcluirDominioGrupoItem(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_EXCLUIR_DOMINIO_GRUPO_ITEM,

            /*esse processo abaixo é para que o valor vá como inteiro para a API, 
            e não como uma strig, por causa das "aspas".*/
            id_dominio_item: parseInt(document.getElementById("id_excluir_dominio_grupo_item").value),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_DOMINIO(), {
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
                FecharModal("excluir_dominio_grupo_item");

                $("#gerenciar_grupo_dominio_valor").modal("show");

                CarregarDominioGrupoItem();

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
}

//#endregion