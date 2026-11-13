<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="inicial_adm.php" class="brand-link text-center">
    <i class="fas fa-hospital-alt mr-2"></i>
    <span class="brand-text font-weight-light">Irmã Clorinda</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="painel_geral.php" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Painel Geral</p>
          </a>
        </li>

        <!-- ============================================== -->
        <!-- SEÇÃO: ATENDIMENTO -->
        <li class="nav-header">ATENDIMENTO</li>
        <!-- ============================================== -->

        <!-- Gestão de Pessoas -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>
              Gestão de Pessoas
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="consultar_pessoa.php" class="nav-link">
                <i class="fas fa-search nav-icon"></i>
                <p>Cadastro e consulta</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Acolhimento -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-hands-helping"></i>
            <p>
              Acolhimento
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="prontuario_digital.php" class="nav-link">
                <i class="fas fa-id-card nav-icon"></i>
                <p>Prontuário Digital</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="cadastro_paciente.php" class="nav-link">
                <i class="fas fa-clipboard-check nav-icon"></i>
                <p>Cadastro paciente</p>
              </a>
            </li>

            <!-- Submenu Triagem -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="fas fa-notes-medical nav-icon"></i>
                <p>
                  Triagem
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="forms_triagem.php" class="nav-link">
                    <i class="fas fa-sign-in-alt nav-icon"></i>
                    <p>Triagem</p>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Submenu Pertences -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="fas fa-briefcase nav-icon"></i>
                <p>
                  Gestão de Pertences
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="inventario_paciente.php" class="nav-link">
                    <i class="fas fa-list-ul nav-icon"></i>
                    <p>Inventário paciente</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item">
              <a href="termos.php" class="nav-link">
                <i class="fas fa-file-alt nav-icon"></i>
                <p>Termos e Documentos</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Cuidado Médico -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-md"></i>
            <p>
              Cuidado Médico
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="receita_medica.php" class="nav-link">
                <i class="fas fa-prescription-bottle-alt nav-icon"></i>
                <p>Receitas Médicas</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="receita_medica_item.php" class="nav-link">
                <i class="fas fa-pills nav-icon"></i>
                <p>Plano de Medicação</p>
              </a>
            </li>

            <!-- Submenu Farmácia -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="fas fa-clinic-medical nav-icon"></i>
                <p>
                  Farmácia
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="cadastro_medicamento.php" class="nav-link">
                    <i class="fas fa-plus-circle nav-icon"></i>
                    <p>Cadastro medicamento</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="estoque_medicamento.php" class="nav-link">
                    <i class="fas fa-boxes nav-icon"></i>
                    <p>Entrada medicamento</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="receita_medica_item.php" class="nav-link">
                    <i class="fas fa-hand-holding-medical nav-icon"></i>
                    <p>Administração medicamento</p>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </li>

        <!-- ============================================== -->
        <!-- SEÇÃO: ADMINISTRAÇÃO -->
        <li class="nav-header">ADMINISTRAÇÃO</li>
        <!-- ============================================== -->

        <!-- Financeiro -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-money-check-alt"></i>
            <p>
              Financeiro
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="cadastro_mov_financeiro.php" class="nav-link">
                <i class="fas fa-cash-register nav-icon"></i>
                <p>Fluxo de caixa</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cadastro_categoria_receita.php" class="nav-link">
                <i class="fas fa-hand-holding-usd nav-icon"></i>
                <p>Categoria de receitas</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cadastro_categoria_despesa.php" class="nav-link">
                <i class="fas fa-tags nav-icon"></i>
                <p>Categoria de despesas</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cadastro_centro_custos.php" class="nav-link">
                <i class="fas fa-sitemap nav-icon"></i>
                <p>Centro de custos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="cadastro_conta.php" class="nav-link">
                <i class="fas fa-university nav-icon"></i>
                <p>Cadastro de contas</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="fechamento_periodo.php" class="nav-link">
                <i class="fas fa-calendar-check nav-icon"></i>
                <p>Fechamento financeiro</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Planos de Pagamento -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-file-invoice"></i>
            <p>
              Planos de Pagamento
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="plano_financeiro.php" class="nav-link">
                <i class="fas fa-list-alt nav-icon"></i>
                <p>Consultar planos</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Agenda e Eventos -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-calendar-alt"></i>
            <p>
              Agenda e Eventos
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="calendario.php" class="nav-link">
                <i class="far fa-calendar-check nav-icon"></i>
                <p>Calendário</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="lista_presenca.php" class="nav-link">
                <i class="fas fa-tasks nav-icon"></i>
                <p>Lista de Presença</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- ============================================== -->
        <!-- SEÇÃO: SISTEMA -->
        <li class="nav-header">INTELIGÊNCIA & SISTEMA</li>
        <!-- ============================================== -->

        <!-- Inteligência -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>
              Inteligência
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="painel_ativos.php" class="nav-link">
                <i class="fas fa-chart-bar nav-icon"></i>
                <p>Painel de Ativos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="demostrativo_setor.php" class="nav-link">
                <i class="fas fa-file-invoice-dollar nav-icon"></i>
                <p>Demonstrativo Setor</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="rel_tranparencia.php" class="nav-link">
                <i class="fas fa-eye nav-icon"></i>
                <p>Transparência</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Configurações -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-cogs"></i>
            <p>
              Configurações
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <!-- Submenu Usuários -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="fas fa-user-shield nav-icon"></i>
                <p>
                  Usuários
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="cadastro_usuario.php" class="nav-link">
                    <i class="fas fa-user-plus nav-icon"></i>
                    <p>Cadastro e consulta</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="alterar_senha.php" class="nav-link">
                    <i class="fas fa-user-plus nav-icon"></i>
                    <p>Alterar senha</p>
                  </a>
                </li>

              </ul>
            </li>

            <!-- Submenu Tabelas Base -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="fas fa-table nav-icon"></i>
                <p>
                  Tabelas base
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="gerenciador_dominio.php" class="nav-link">
                    <i class="fas fa-balance-scale nav-icon"></i>
                    <p>Gerenciador de domínios</p>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </li>

        <!-- Logout Sutil e Sobrio -->
        <li class="nav-item mt-4 pb-4">
          <a href="../acesso/logout.php" class="nav-link btn-logout-custom">
            <i class="fas fa-power-off nav-icon mr-2"></i>
            <p>Sair do Sistema</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>