<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        .adicionar {
            height: 80vh;
            display: flex;
            flex-direction: column;
            max-width: 90%;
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
            height: 700px;
        }

        .adicionar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ccc;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .acoes{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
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
            align-items: center;
            justify-content: flex-end;
        }
    </style>
</head>
<body>
    <div class="">
        <div class="fila">
            <div class="adicionar" style="width: 100%; margin-top:20px;">
                <div class="adicionar-card">
                    <div class="adicionar-header">
                        <h4 class="modal-title">Fila de Antedimentos - <span id="referencia" class="modal-title">Criminal</span></h4>
                        <div class="acoes">
                            <input type="text" id="pesquisar" class="form-control" style="width: 400px;" placeholder="Pesquisar">
                            <button type="button" id="botao_atualizar_fila" class="btn btn-primary pull-right"><span class="fa fa-sync"></span> Atualizar fila</button>
                            <button class="btn btn-danger" type="button" data-toggle="modal" data-target="#modal_esvaziar_fila" id="botao_modal_esvaziar">
                                <i class="fa fa-times"></i> Esvaziar fila
                            </button>
                        </div>
                    </div>
                    <div class="adicionar-body">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome</th>
                                    <th>Senha</th>
                                    <th>Preferencial</th>
                                    <th>Matéria</th>
                                    <th>Guichê</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tabela_fila">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_atendimento" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                        <div>
                            <h4 class="modal-title">ATENDIMENTO</h4>
                        </div>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="botao_atendimento_iniciar" class="btn btn-success">Iniciar atendimento</button>
                        <button type="button" id="botao_atendimento_ausente" class="btn btn-danger">Usuário ausente</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_chamar" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                        <h4 class="modal-title">Confirmar chamado?</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="botao_chamar_atendimento" class="btn btn-success" data-toggle='modal' data-target='#modal_atendimento'>Chamar atendimento</button>
                        <button type="button" id="botao_cancelar_atendimento" class="btn btn-danger" data-dismiss="modal">Voltar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_esvaziar_fila" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div style="padding: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e5e5;">
                            <h4 class="modal-title">IMPORTANTE</h4>
                            <button type="button" class="close pull-right" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p style="font-size: 15px">Deseja esvaziar a fila de <strong>Criminal</strong> por completo?</p> 
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="botao_esvaziar" class="btn btn-success" style="width: 80px">Sim</button>
                            <button type="button" data-dismiss="modal" class="btn btn-danger" style="width: 80px">Não</button>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Scripts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="./api/tela_atendente_geral.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    
    </div>
</body>
</html>
