<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Triagem de Entrada - Prontuário</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .nav-tabs .nav-link { color: #495057; font-weight: 500; }
        .nav-tabs .nav-link.active { color: #0d6efd; font-weight: bold; border-bottom: 3px solid #0d6efd; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius: 10px; margin-top: 20px;}
        .table th { background-color: #f8f9fa; font-size: 0.9rem; }
        .form-label { font-weight: 500; font-size: 0.85rem; color: #6c757d; }
    </style>
</head>




<body>

<div class="container mt-4 mb-5">
    
    <!-- Cabeçalho do Paciente -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Triagem de Entrada</h4>
            <small class="text-muted">Paciente: <strong>João da Silva</strong> | Internação: #1024 | Data: 24/05/2024 10:30</small>
        </div>
        <button class="btn btn-success">Finalizar Triagem</button>
    </div>

    <!-- Navegação por Abas -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="geral-tab" data-bs-toggle="tab" data-bs-target="#geral" type="button" role="tab">1. Avaliação Geral</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="substancias-tab" data-bs-toggle="tab" data-bs-target="#substancias" type="button" role="tab">2. Uso de Substâncias</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="saude-tab" data-bs-toggle="tab" data-bs-target="#saude" type="button" role="tab">3. Condições de Saúde</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="riscos-tab" data-bs-toggle="tab" data-bs-target="#riscos" type="button" role="tab">4. Riscos</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="medicamentos-tab" data-bs-toggle="tab" data-bs-target="#medicamentos" type="button" role="tab">5. Medicamentos</button>
        </li>
    </ul>

    <!-- Conteúdo das Abas -->
    <form action="/salvar-triagem-entrada" method="POST">
        <div class="tab-content" id="myTabContent">
            
            <!-- ABA 1: Avaliação Geral (Tabela Mãe) -->
            <div class="tab-pane fade show active card p-4" id="geral" role="tabpanel">
                <h6 class="text-primary border-bottom pb-2">Avaliação Clínica Inicial</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Estado Geral</label>
                        <select class="form-select" name="estado_geral_id">
                            <option value="">Selecione...</option>
                            <option value="1">Bom</option>
                            <option value="2">Regular</option>
                            <option value="3">Debilitado</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Condição Física</label>
                        <select class="form-select" name="condicao_fisica_id">
                            <option value="">Selecione...</option>
                            <option value="1">Estável</option>
                            <option value="2">Com lesões</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Condição Psicológica</label>
                        <select class="form-select" name="condicao_psicologica_id">
                            <option value="">Selecione...</option>
                            <option value="1">Consciente e Orientado</option>
                            <option value="2">Confuso</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mt-4">
                        <label class="form-label">Comportamento</label>
                        <select class="form-select" name="comportamento_id">
                            <option value="">Selecione...</option>
                            <option value="1">Calmo</option>
                            <option value="2">Agitado</option>
                        </select>
                    </div>
                    <div class="col-md-9 mt-4">
                        <label class="form-label">Obs. Comportamento</label>
                        <input type="text" class="form-control" name="obs_comportamento" placeholder="Descreva se necessário">
                    </div>

                    <div class="col-md-3 mt-4">
                        <label class="form-label">Sono</label>
                        <select class="form-select" name="sono_id">
                            <option value="">Selecione...</option>
                            <option value="1">Bom</option>
                            <option value="2">Insônia</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-4">
                        <label class="form-label">Alimentação</label>
                        <select class="form-select" name="alimentacao_id">
                            <option value="">Selecione...</option>
                            <option value="1">Aceitando bem</option>
                            <option value="2">Recusando</option>
                        </select>
                    </div>
                    
                    <div class="col-12 mt-4">
                        <label class="form-label">Avaliação Geral do Dia (Resumo)</label>
                        <textarea class="form-control" name="avaliacao_geral_dia" rows="3" placeholder="Resumo clínico da admissão..."></textarea>
                    </div>
                </div>
            </div>

            <!-- ABA 2: Uso de Substâncias (Tabela Filha) -->
            <div class="tab-pane fade card p-4" id="substancias" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="text-primary mb-0">Histórico de Uso (1:N)</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary">+ Adicionar Substância</button>
                </div>
                <!-- Exemplo de uma linha adicionada -->
                <div class="row g-2 mb-2 align-items-end bg-light p-2 rounded border">
                    <div class="col-md-3">
                        <label class="form-label">Substância</label>
                        <select class="form-select" name="substancia_id[]">
                            <option value="1">Álcool</option>
                            <option value="2">Cocaína</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Via</label>
                        <select class="form-select" name="via_id[]">
                            <option value="1">Oral</option>
                            <option value="2">Inalada</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Frequência</label>
                        <select class="form-select" name="frequencia_id[]">
                            <option value="1">Diária</option>
                            <option value="2">Semanal</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Último Uso</label>
                        <input type="date" class="form-control" name="ultimo_uso[]">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Obs</label>
                        <input type="text" class="form-control" name="obs_substancia[]">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100">X</button>
                    </div>
                </div>
            </div>

            <!-- ABA 3: Condições de Saúde -->
            <div class="tab-pane fade card p-4" id="saude" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="text-primary mb-0">Comorbidades / Alergias</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary">+ Adicionar Condição</button>
                </div>
                <div class="row g-2 mb-2 align-items-end bg-light p-2 rounded border">
                    <div class="col-md-3">
                        <label class="form-label">Tipo</label>
                        <select class="form-select" name="tipo_condicao_id[]">
                            <option value="1">Comorbidade</option>
                            <option value="2">Alergia</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Descrição (Doença/Agente)</label>
                        <input type="text" class="form-control" name="descricao_condicao[]">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Em Tratamento?</label>
                        <select class="form-select" name="em_tratamento[]">
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Obs</label>
                        <input type="text" class="form-control" name="obs_condicao[]">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100">X</button>
                    </div>
                </div>
            </div>

            <!-- ABA 4: Riscos -->
            <div class="tab-pane fade card p-4" id="riscos" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="text-primary mb-0">Avaliação de Riscos</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary">+ Adicionar Risco</button>
                </div>
                <div class="row g-2 mb-2 align-items-end bg-light p-2 rounded border">
                    <div class="col-md-4">
                        <label class="form-label">Tipo de Risco</label>
                        <select class="form-select" name="tipo_risco_id[]">
                            <option value="1">Suicídio</option>
                            <option value="2">Fuga</option>
                            <option value="3">Abstinência Grave</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Gravidade</label>
                        <select class="form-select" name="gravidade_risco[]">
                            <option value="1">Baixo</option>
                            <option value="2">Médio</option>
                            <option value="3">Alto</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Observação</label>
                        <input type="text" class="form-control" name="obs_risco[]">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100">X</button>
                    </div>
                </div>
            </div>

            <!-- ABA 5: Medicamentos -->
            <div class="tab-pane fade card p-4" id="medicamentos" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="text-primary mb-0">Medicamentos de Uso Contínuo</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary">+ Adicionar Medicamento</button>
                </div>
                <div class="row g-2 mb-2 align-items-end bg-light p-2 rounded border">
                    <div class="col-md-4">
                        <label class="form-label">Nome do Medicamento</label>
                        <input type="text" class="form-control" name="nome_medicamento[]" placeholder="Ex: Fluoxetina">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dosagem</label>
                        <input type="text" class="form-control" name="dosagem[]" placeholder="Ex: 20mg">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Frequência</label>
                        <select class="form-select" name="frequencia_medicamento[]">
                            <option value="1">1x ao dia</option>
                            <option value="2">2x ao dia</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Uso Contínuo?</label>
                        <select class="form-select" name="uso_continuo[]">
                            <option value="1">Sim</option>
                            <option value="0">Não</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger w-100">X</button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>