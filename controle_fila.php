<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de controle e cadastro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
    .all{
        font-family: "Open Sans", sans-serif;
    }

    .fila {
        margin: auto;
        width: 90%;
    }

    .fila-header {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-title {
        font-size: 20px;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5) !important;
    }

    .btn-black {
        background-color: #000000;
        color: #ffffff;
        border: none;
    }

    .btn-black:hover {
        background-color: #1a1a1a;
    }

    #modal_adicionar .modal-dialog,
    #modal_atualizar_cadastro .modal-dialog {
        max-width: 90%;
    }

    #modal_adicionar .modal-content,
    #modal_atualizar_cadastro .modal-content {
        height: 80vh;
        display: flex;
        flex-direction: column;
    }

    #modal_adicionar .modal-body,
    #modal_atualizar_cadastro .modal-body {
        overflow-y: auto;
        flex: 1;
    }

    .adicionar-card {
        background-color: #ffffff;
        border: 1px solid #ddd;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        padding: 20px;
        width: 100%;
        box-sizing: border-box;
        overflow: hidden;
        height: 600px;
    }

    .adicionar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }

    .adicionar-body {
        height: 500px; 
        overflow-y: auto; 
        margin-bottom: 20px;
    }

    .adicionar-body table {
        border-collapse: collapse;
        width: 100%;
        table-layout: fixed;
    }

    /* DEIXA O THEAD ESTÁTICO NO ATO DE SCROLL */
    .adicionar-body thead {
        /* position: sticky;
        top: 0;
        z-index: 2; */
        background-color: #f8f9fa; 
    }

    .adicionar-footer {
        display: flex;
        justify-content: flex-start;
        gap: 10px;
    }

    .adicionar-actions{
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
    }

    /* --- CÓDIGO ATUALIZADO --- */
    /* Ativa o dropdown ao passar o mouse e corrige a lacuna */
    .btn-group:hover > .dropdown-menu {
        display: block;
        margin-top: 0; /* Remove a lacuna entre o botão e o menu */
    }
    /* --- FIM DO CÓDIGO ATUALIZADO --- */

</style>
</head>
<body>
    <div class="">
        <div class="fila">
            <div class="text-center">
                <h1 class="mb-2" style="font-size:32px">CONTROLE DE FLUXO</h1>
                <div class="btn-group mb-4">
                    <button class="btn btn-success" type="button" data-toggle="modal" data-target="#modal_cadastro">
                        <i class="fa fa-user"></i> Cadastrar Usuário
                    </button>
                    <button class="btn btn-primary" type="button" onclick="window.location.href = '../inventario/tela_aguardo.php';" id="botao_tela_fila">
                        <i class="fa fa-tv"></i> Tela Fila
                    </button>
                    <div class="btn-group">
                        <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-podcast"></i> Guichês
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="../inventario/index.php?p=tela_atendente_civel" style="padding: 10px 15px; display: block;">Cível</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_criminal" style="padding: 10px 15px; display: block;">Criminal</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_familia" style="padding: 10px 15px; display: block;">Família</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_fazenda" style="padding: 10px 15px; display: block;">Fazenda</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_infancia_juventude" style="padding: 10px 15px; display: block;">Infância e Juventude</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_jec" style="padding: 10px 15px; display: block;">JEC</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_jecrim" style="padding: 10px 15px; display: block;">JECRIM</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_orfaos_sucessoes" style="padding: 10px 15px; display: block;">Órfãos e Sucessões</a></li>
                            <li><a href="../inventario/index.php?p=tela_atendente_violencia_domestica" style="padding: 10px 15px; display: block;">Violência Doméstica</a></li>
                        </ul>
                    </div>
                    <button class="btn btn-danger" type="button" data-toggle="modal" data-target="#modal_finalizar_atendimentos" id="botao_finalizar_atendimentos">
                        <i class="fa fa-reply" aria-hidden="true"></i> Reiniciar senhas
                    </button>
                </div>
            </div>

            <div id="modal_adicionar" class="mt-4" style="width: 100%; margin-top:20px;">
                <div class="adicionar-card">
                    <div class="adicionar-header">
                        <h4 class="modal-title">Adicionar usuário à fila</h4>
                        <div class="adicionar-actions" style="margin-bottom: 8px;">
                            <input type="text" id="pesquisar" class="form-control" style="width: 400px;" placeholder="Pesquisar">
                            <button class="btn btn-default" type="button" data-toggle="modal" data-target="#modal_materia">
                                <i class="fa fa-plus"></i> <b>Matéria</b>
                            </button>
                        </div>
                    </div>
                    <div class="adicionar-body">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome</th>
                                    <th>Documento</th>
                                    <th>N° de telefone</th>
                                    <th>Preferencial</th>
                                    <th>Matéria</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tabela_usuarios">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        
            <!-- <center><button class="btn btn-default" style="margin: 5px auto; width: 100%" type="button" data-toggle="modal" data-target="#modal_finalizar_atendimentos" id="botao_finalizar_atendimentos">
                <i class="fa fa-id-card"></i> Reiniciar senhas
            </button></center> -->

            <div class="modal fade" id="modal_cadastro" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title">Cadastrar usuário</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="form-cadastro">
                                <div class="form-group">
                                    <label for="input-nome-usuario">Nome:<span style="color: red;">*</span></label>
                                    <input type="text" id="input-nome-usuario" class="form-control" require>
                                </div>
                                <div class="form-group">
                                    <label for="input-documento-usuario">Documento:</label>
                                    <div class="row">
                                        <div class="col-xs-4">
                                            <select id="tipo_documento" class="form-control">
                                                <option value="rg">RG</option>
                                                <option value="cpf">CPF</option>
                                                <option value="cnpj">CNPJ</option>
                                            </select>
                                        </div>
                                        <div class="col-xs-8">
                                            <input type="text" id="input-documento-usuario" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="input-telefone-usuario">Telefone:</label>
                                    <input type="text" id="input-telefone-usuario" class="form-control">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="botao-cadastro" class="btn btn-success" form="form-cadastro">Cadastrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Atualizar Cadastro -->
            <div class="modal fade" id="modal_atualizar_cadastro" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title">Atualizar usuário</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Documento</th>
                                        <th>N° de telefone</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="tabela_usuarios2">
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <div class="form-inline pull-left">
                                <input type="text" class="form-control" id="pesquisar2" placeholder="Pesquisar">
                            </div>
                            <div class="form-inline pull-right">
                                <button class="btn btn-success" data-dismiss="modal">Concluido</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Atualizar Cadastro 2 -->
            <div class="modal fade" id="modal_atualizar_cadastro2" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title">Atualizar usuário</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <!-- Conteúdo será carregado dinamicamente -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="botao_atualizar_cadastro_modal" class="btn btn-success" form="form-cadastro"><i class="fa fa-retweet"></i> Atualizar</button>
                            <button type="button" id="botao_excluir_usuario" class="btn btn-danger" form="form-cadastro"><i class="fa fa-trash"></i> Excluir</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal fade" id="modal_finalizar_atendimentos" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> CUIDADO</h4>
                            <button type="button" class="close pull-right" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p style="font-size: 15px">Deseja finalizar os atendimentos? As senhas atuais serão zeradas.</p> 
                            <label for="senha" style="font-weight: bold;font-size: 12px;">Senha:<span style="color:red">*</span></label>
                            <input type="password" name="senha" id="senha" placeholder="Digite a senha para reiniciação" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="botao_finalizar" class="btn btn-success" style="width: 80px">Sim</button>
                            <button type="button" data-dismiss="modal" class="btn btn-danger" style="width: 80px">Não</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal_materia" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title">Matéria</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="form-materia" onsubmit="return false;"> <!-- impede submit -->
                                <div class="form-group">
                                    <label for="input-materia">Nome:<span style="color: red;">*</span></label>
                                    <input type="text" id="input-materia" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <div style="display:flex; align-items:center; justify-content: space-between; margin-bottom:5px;">
                                        <label for="input-guiches">Informe os guichês responsáveis pela matéria (se houver):</label>
                                        <button type="button" id="botao-guiches" class="btn btn-primary"><i class="fa fa-plus"></i> Novo</button>
                                    </div>
                                    <div id="guiches">
                                        <input type="number" id="input-guiches" class="form-control">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="botao-materia" class="btn btn-success">Registrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <script src="https://unpkg.com/imask"></script>
        <script src="./api/controle_fila.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    </div>
</body>
</html>
