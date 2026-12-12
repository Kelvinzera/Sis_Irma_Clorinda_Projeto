<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Internação - Admissão</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius: 10px; }
        .card-header { background-color: #0d6efd; color: white; border-radius: 10px 10px 0 0 !important; font-weight: bold; }
        .form-label { font-weight: 500; color: #495057; font-size: 0.9rem; }
        .section-title { font-size: 1.1rem; color: #0d6efd; border-bottom: 2px solid #e9ecef; padding-bottom: 5px; margin-bottom: 15px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            
            <!-- Cabeçalho da Página -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><i class="bi bi-door-open"></i> Admissão de Paciente</h4>
                <a href="#" class="btn btn-outline-secondary btn-sm">Voltar para Lista</a>
            </div>

            <form action="/salvar-internacao" method="POST">
                <!-- Card Principal -->
                <div class="card">
                    <div class="card-header py-3">
                        Dados do Episódio de Internação
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Bloco 1: Paciente -->
                        <div class="section-title">1. Identificação do Paciente</div>
                        
                        <!-- Campo de busca (Autocomplete/Select) -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="paciente_id" class="form-label">Paciente <span class="text-danger">*</span></label>
                                <!-- Em um sistema real, isso seria um Select2 ou um campo de busca assíncrona -->
                                <select class="form-select" id="paciente_id" name="paciente_id" required>
                                    <option value="" selected disabled>Busque pelo nome ou CPF do paciente...</option>
                                    <option value="1">João da Silva (CPF: 123.456.789-00)</option>
                                    <option value="2">Maria Oliveira (CPF: 987.654.321-00)</option>
                                    <option value="novo">+ Cadastrar Novo Paciente</option>
                                </select>
                                <div class="form-text">O cadastro demográfico fica na tabela de pacientes. Aqui criamos a estadia.</div>
                            </div>
                        </div>

                        <!-- Bloco 2: Detalhes da Internação -->
                        <div class="section-title mt-4">2. Detalhes da Entrada</div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="data_entrada" class="form-label">Data e Hora da Entrada <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="data_entrada" name="data_entrada" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_internacao_id" class="form-label">Tipo de Internação <span class="text-danger">*</span></label>
                                <select class="form-select" id="tipo_internacao_id" name="tipo_internacao_id" required>
                                    <option value="" selected disabled>Selecione...</option>
                                    <option value="1">Voluntária</option>
                                    <option value="2">Involuntária</option>
                                    <option value="3">Judicial</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="quem_solicitou" class="form-label">Quem Solicitou / Origem</label>
                                <input type="text" class="form-control" id="quem_solicitou" name="quem_solicitou" placeholder="Ex: Próprio paciente, Família, CAPS...">
                            </div>
                            <div class="col-md-6">
                                <label for="responsavel_id" class="form-label">Responsável Legal (se aplicável)</label>
                                <input type="text" class="form-control" id="responsavel_id" name="responsavel_id" placeholder="Nome e CPF do responsável">
                            </div>
                        </div>

                        <!-- Bloco 3: Observações Iniciais -->
                        <div class="section-title mt-4">3. Observações da Admissão</div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="obs_admissao" class="form-label">Observações Iniciais (Opcional)</label>
                                <textarea class="form-control" id="obs_admissao" name="obs_admissao" rows="3" placeholder="Informações trazidas no ato da entrada, estado em que chegou, etc."></textarea>
                            </div>
                        </div>

                        <!-- Status Oculto (Controlado pelo Backend) -->
                        <input type="hidden" name="status_id" value="1"> <!-- 1 = Em Admissão -->

                    </div>
                    
                    <!-- Rodapé do Card -->
                    <div class="card-footer bg-white py-3 text-end border-top-0">
                        <button type="button" class="btn btn-light me-2">Salvar Rascunho</button>
                        <button type="submit" class="btn btn-primary">
                            Confirmar Admissão e Iniciar Triagem &rarr;
                        </button>
                    </div>
                </div>
            </form>

            <div class="alert alert-info mt-3" role="alert">
                <strong>Ação do Botão Azul:</strong> Ao clicar, o sistema cria a internação com status <strong>"Em Admissão"</strong>, registra quem criou e redireciona o usuário para a tela de <strong>Triagem de Entrada</strong>.
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>