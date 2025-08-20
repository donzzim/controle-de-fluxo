document.addEventListener("DOMContentLoaded", function () {
    let materia = document.getElementById("referencia").textContent.trim().toLowerCase();

    switch (materia) {
        case 'jec':
            materia = 'jec';
            break;
        case 'cível':
            materia = 'civel';
            break;
        case 'família':
            materia = 'familia';
            break;
        case 'criminal':
            materia = 'criminal';
            break;
        case 'fazenda':
            materia = 'fazenda';
            break;
        case 'jecrim':
            materia = 'jecrim';
            break;
        case 'infância e juventude':
            materia = 'infancia_juventude';
            break;
        case 'órfãos e sucessões':
            materia = 'orfaos_sucessoes';
            break;
        case 'violência doméstica':
            materia = 'violencia_domestica';
            break;
        default:
            console.warn("Matéria não identificada.");
            break;
    }

    function carregarFila() {

        $.ajax({
            type: 'POST',
            url: '../inventario/api/tela_atendente_geral.api.php',
            data: {
                'listarFila': 's',
                'materia': materia
            },
            dataType: 'html',
            success: function (data) {
                $('#tabela_fila').html(data);
            }
        });
    }

    $(document).ready(function () {
        carregarFila();

        $("#pesquisar").on("keyup", function () {
            const value = $(this).val().toLowerCase();
            $("#tabela_fila tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

    });

    $(document).on('click', '#botao_chamar', function () {
        const $row = $(this).closest('tr');
        const id = $(this).data("id");
        const nomeUsuario = $row.find("td:eq(0)").text().trim();
        const senha = $row.find("td:eq(1)").text().trim();
        const preferencial = $row.find("td:eq(2)").text().trim();
        const materia_atual = $row.find("td:eq(3)").text().trim();
        const guiche = $row.find("td:eq(4) select").val();

        if (guiche === "default") {
            toastr.warning('Informe seu guichê!', 'Atenção');
            return;
        }
        else {
            $.ajax({
                url: '../inventario/api/tela_atendente_geral.api.php',
                type: 'POST',
                data: {
                    'chamarAtendimento': 's',
                    id_atendimento: id,
                    nome: nomeUsuario,
                    senha: senha,
                    preferencial: preferencial,
                    materia: materia_atual,
                    guiche: guiche
                },
                success: function (response) {
                    $('#modal_atendimento .modal-body').html(response);
                    // $('#modal_atendimento').show();
                    // TENTAR MEXER NA API PARA QUE O MODAL SO ABRA SE O GUICHE TIVER SELECIONADO (MUDAR O 'data-toggle' e 'data-target')
                },
                error: function () {
                    toastr.error('Erro ao chamar usuário!', 'Erro');
                }
            });
        }
    });

    $(document).on('click', '#botao_chamar_atendimento', function () {
        toastr.info('Usuário chamado! Aguarde...');
        $('#modal_chamar').remove();
        // $('#modal_chamar .modal-backdrop').remove();
    });

    $(document).on('click', '#botao_atendimento_iniciar', function () {
        const nomeUsuario = $('#input-atendimento-nome').val();
        const senha = $('#input-atendimento-senha').val();
        const preferencial = $('#input-atendimento-preferencia').val();
        const materia_atual = $('#input-atendimento-materia').val();
        const guiche = $('#input-atendimento-guiche').val();

        // NOVO: Verifica se a chamada sigilosa está marcada
        const isSigiloso = $('#chamada-sigilosa').is(':checked');

        $.ajax({
            url: '../inventario/api/tela_atendente_geral.api.php',
            type: 'POST',
            data: {
                'iniciarAtendimento': 's',
                nome: nomeUsuario,
                senha: senha,
                preferencial: preferencial,
                materia: materia_atual,
                guiche: guiche,
                'sigiloso': isSigiloso // NOVO: Envia a informação para a API
            },
            success: function (data) {
                if (data.erro) {
                    toastr.error(data.mensagem, 'Erro');
                } else {
                    toastr.success('Antendimento iniciado!', 'Sucesso');
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                }
            },
            error: function (data) {
                toastr.error('Erro ao chamar usuário!', 'Erro');
            }
        });
    });

    $(document).on('click', '#botao_atendimento_ausente', function () {
        const nomeUsuario = $('#input-atendimento-nome').val();
        const senha = $('#input-atendimento-senha').val();
        const preferencial = $('#input-atendimento-preferencia').val();
        const materia_atual = $('#input-atendimento-materia').val();
        const guiche = $('#input-atendimento-guiche').val();
        $.ajax({
            url: '../inventario/api/tela_atendente_geral.api.php',
            type: 'POST',
            data: {
                'usuarioAusente': 's',
                nome: nomeUsuario,
                senha: senha,
                preferencial: preferencial,
                materia: materia_atual,
                guiche: guiche
            },
            success: function () {
                toastr.warning('Usuário registrado como ausente!');
                setTimeout(function () {
                    location.reload();
                }, 2000);
            },
            error: function () {
                toastr.error('Erro ao regitrar ausência do usuário!', 'Erro');
            }
        });
    });

    $(document).on('click', '#botao_esvaziar', function (e) {
        $.ajax({
            type: 'POST',
            url: '../inventario/api/tela_atendente_geral.api.php',
            data: {
                'esvaziarFila': 's',
                materia: materia
            },
            dataType: 'html',
            success: function () {
                toastr.success("Fila vazia!");
                console.log("Fila vazia!");
                setTimeout(function () {
                    location.reload();
                }, 2000);
            },
            error: function () {
                toastr.error("Erro ao esvaziar fila!");
            }
        });
    });

    $(document).on('click', '#botao_atualizar_fila', function () {
        $('#pesquisar').val('');
        carregarFila();
    });
});
