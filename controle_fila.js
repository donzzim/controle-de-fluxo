document.addEventListener("DOMContentLoaded", function () {
    function carregarFila() {
        $.ajax({
            type: 'POST',
            url: '../inventario/api/controle_fila.api.php',
            data: {
                'listarusuariosfila': 's'
            },
            dataType: 'html',
            success: function (data) {
                $('#tabela_usuarios').html(data);
            }
        });
    }

    let maskDocumento = null;
    let maskDocumentoAtualizar = null;

    function aplicarMascaraDocumento(tipo, inputId, limpar = false) {
        const input = document.getElementById(inputId);
        if (!input) return;

        if (inputId === 'input-documento-usuario' && maskDocumento) {
            maskDocumento.destroy();
            maskDocumento = null;
        }

        if (inputId === 'documento_usuario_atualizar' && maskDocumentoAtualizar) {
            maskDocumentoAtualizar.destroy();
            maskDocumentoAtualizar = null;
        }

        if (limpar) input.value = "";

        let mascara = null;
        let placeholderEsperado = "";

        switch (tipo) {
            case 'cpf':
                mascara = IMask(input, { mask: '000.000.000-00' });
                placeholderEsperado = "CPF";
                break;

            case 'rg':
                placeholderEsperado = "RG";
                mascara = IMask(input, {
                    mask: [
                        { mask: '0.000.000' },
                        { mask: '00.000.000-0' }
                    ]
                });
                break;

            case 'cnpj':
                mascara = IMask(input, { mask: '00.000.000/0000-00' });
                placeholderEsperado = "CNPJ";
                break;
        }

        input.placeholder = placeholderEsperado;

        if (inputId === 'input-documento-usuario') {
            maskDocumento = mascara;
        } else {
            maskDocumentoAtualizar = mascara;
        }

        setTimeout(() => {
            if (input.placeholder !== placeholderEsperado) {
                aplicarMascaraDocumento(tipo, inputId, limpar);
            }
        }, 100);
    }



    $(document).ready(function () {
        carregarFila();

        IMask(document.getElementById('input-telefone-usuario'), {
            mask: '(00)00000-0000'
        });

        // IMask(document.getElementById('telefone_usuario_atualizar'), {
        //     mask: '(00)00000-0000'
        // });

        aplicarMascaraDocumento($('#tipo_documento').val(), 'input-documento-usuario');
        $('#tipo_documento').on('change', function () {
            aplicarMascaraDocumento($(this).val(), 'input-documento-usuario', true);
        });

        const form_cadastro = document.getElementById("form-cadastro");

        form_cadastro.addEventListener('submit', function (e) {
            e.preventDefault();

            const nome_usuario = document.getElementById("input-nome-usuario");
            const tipo_documento_usuario = document.getElementById("tipo_documento");
            const documento_usuario = document.getElementById("input-documento-usuario");
            const telefone_usuario = document.getElementById("input-telefone-usuario");

            if (nome_usuario.value.trim() === "") {
                toastr.warning("É obrigatório preencher o nome");
                return;
            }

            $.ajax({
                type: 'POST',
                url: '../inventario/api/controle_fila.api.php',
                data: {
                    cadastro: 's',
                    nome: nome_usuario.value,
                    tipo_documento: tipo_documento_usuario.value,
                    documento: documento_usuario.value,
                    telefone: telefone_usuario.value,
                },
                dataType: 'html',
                success: function () {
                    toastr.success("Usuário cadastrado com sucesso!");
                    form_cadastro.reset();
                    // $('#modal_cadastro').modal('hide');
                    // $('.modal-backdrop').remove();
                    location.reload();
                },
                error: function () {
                    toastr.error("Erro ao cadastrar o usuário.");
                }
            });

        });

        $("#pesquisar, #pesquisar2").css("width", "400px");

        $("#pesquisar").on("keyup", function () {
            const value = $(this).val().toLowerCase();
            $("#tabela_usuarios tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        $("#pesquisar2").on("keyup", function () {
            const value = $(this).val().toLowerCase();
            $("#tabela_usuarios2 tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    // $(document).on('click', '#botao_atualizar_cadastro', function (e) {
    //     $.ajax({
    //         type: 'POST',
    //         url: '../inventario/api/controle_fila.api.php',
    //         data: {
    //             'listarusuariosatualizar': 's'
    //         },
    //         dataType: 'html',
    //         success: function (data) {
    //             $('#modal_atualizar_cadastro tbody').html(data);
    //         }
    //     });
    // });

    $(document).on('click', '#botao_finalizar', function (e) {
        const senha = document.getElementById("senha").value
        if (senha === "admin123") {
            $.ajax({
                type: 'POST',
                url: '../inventario/api/controle_fila.api.php',
                data: {
                    'finalizarAtendimentos': 's'
                },
                dataType: 'html',
                success: function () {
                    toastr.success("Atendimentos finalizados, senhas zeradas!");
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                },
                error: function () {
                    toastr.error("Erro ao finalizar atendimentos!");
                }
            });
        }
        else {
            toastr.error("Senha incorreta");
        }
    });

    $(document).on('click', '#botao_adicionar', function () {
        const botao = $(this);
        const $row = $(this).closest('tr');
        const nomeUsuario = $row.find('td').eq(0).text().trim();
        const assuntoSelecionado = botao.closest('tr').find('#selecionar_assunto').val();
        const preferencialSelecionado = botao.closest('tr').find('#tipo_preferencia').val();
        const senhaUsuario = gerarSenha(assuntoSelecionado, preferencialSelecionado);

        if (assuntoSelecionado == "default") {
            toastr.warning('Por favor, selecione uma matéria antes de continuar.', 'Atenção');
            return;
        }

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'adicionarFila': 's',
                nome: nomeUsuario,
                assunto: assuntoSelecionado,
                preferencial: preferencialSelecionado,
                senha: senhaUsuario
            },
            success: function (response) {
                toastr.info(senhaUsuario, 'Senha Gerada:');
                toastr.success('Usuário adicionado à fila com sucesso.', 'Sucesso');
                $row.remove();
            },
            error: function () {
                toastr.error('Erro ao adicionar à fila. Tente novamente.', 'Erro');
            }
        });
    });

    const contadorSenhas = {
        criminal: 0,
        civel: 0,
        familia: 0,
        fazenda: 0,
        jec: 0,
        jecrim: 0,
        violencia_domestica: 0,
        orfaos_sucessoes: 0,
        infancia_juventude: 0
    };

    function gerarSenha(materia, preferencia) {
        const ultimaSenha = consultarUltimaSenha(materia);
        const prefixos = {
            criminal: 'A',
            civel: 'B',
            familia: 'C',
            fazenda: 'D',
            jec: 'E',
            jecrim: 'F',
            violencia_domestica: 'G',
            orfaos_sucessoes: 'H',
            infancia_juventude: 'I'
        };

        const sufixosPreferencia = {
            'nao': '',
            'advogado': '-A',
            'prioridade-legal': '-L',
            'prioridade-80': '-E',
            'rechamada': '-R',
        };

        if (!(materia in contadorSenhas)) return '';

        let numero = 1;

        if (ultimaSenha) {
            const match = ultimaSenha.match(/\d+/);
            if (match) {
                numero = parseInt(match[0]) + 1;
            }
        }

        contadorSenhas[materia] = numero;

        const letra = prefixos[materia];
        const sufixo = sufixosPreferencia[preferencia] || '';

        return `${letra}${numero}${sufixo}`;
    }

    function consultarUltimaSenha(materia) {
        let ultimaSenha = null;

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'consultarSenha': 's',
                materia: materia
            },
            async: false,
            success: function (resposta) {
                try {
                    const obj = JSON.parse(resposta);
                    ultimaSenha = obj.ultimaSenha || null;
                } catch (e) {
                    ultimaSenha = resposta;
                }
            },
            error: function () {
                console.error("Erro ao consultar última senha.");
            }
        });

        return ultimaSenha;
    }

    $(document).on('click', '#botao_modal_atualizar', function (e) {
        const botao = $(this);
        const idUsuario = botao.data('id');

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'atualizarusuario': 'atualizarusuario',
                id_usuario: idUsuario
            },
            success: function (html) {
                $('#modal_atualizar_cadastro2 .modal-body').html(html);
                $('#modal_atualizar_cadastro2').modal('show');

                setTimeout(() => {
                    const tipo = $('#tipo_documento_usuario_atualizar').val();
                    aplicarMascaraDocumento(tipo, 'documento_usuario_atualizar');
                }, 300);
            }
        });
    });


    $(document).on('change', '#tipo_documento_usuario_atualizar', function () {
        const tipo = $(this).val();
        aplicarMascaraDocumento(tipo, 'documento_usuario_atualizar', true);
    });

    $(document).on('click', '#botao_excluir_usuario', function (e) {
        e.preventDefault();

        const idUsuario = $('#id_usuario_atualizar').val();

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'excluirUsuario': 's',
                id_usuario: idUsuario,
            },
            success: function (data) {
                if (data.erro) {
                    toastr.error('Erro ao excluir usuário. Tente novamente.', 'Erro');
                }
                else {
                    toastr.success('Usuário excluido!', 'Sucesso');
                }
                setTimeout(function () {
                    location.reload();
                }, 2000);
                // $('#modal_atualizar_cadastro').modal('hide');
                // $('#modal_atualizar_cadastro2').modal('hide');
                // $('.modal-backdrop').remove();
                // toastr.success('Usuário excluido!', 'Sucesso');
            },
            error: function () {
                toastr.error('Erro ao excluir usuário. Tente novamente.', 'Erro');
            }
        });
    });

    $(document).on('click', '#botao_atualizar_cadastro_modal', function (e) {
        e.preventDefault();

        const idUsuario = $('#id_usuario_atualizar').val();
        const nome = $('#nome_usuario_atualizar').val();
        const tipoDocumento = $('#tipo_documento_usuario_atualizar').val();
        const documento = $('#documento_usuario_atualizar').val();
        const telefone = $('#telefone_usuario_atualizar').val();

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'atualizarusuarioModal': 's',
                id_usuario: idUsuario,
                nome: nome,
                tipo_documento: tipoDocumento,
                documento: documento,
                telefone: telefone
            },
            success: function () {
                toastr.success('Usuário atualizado com sucesso.', 'Sucesso');
                $('#modal_atualizar_cadastro').modal('hide');
                $('#modal_atualizar_cadastro2').modal('hide');
                $('.modal-backdrop').remove();
                location.reload();
            },
            error: function () {
                toastr.error('Erro ao atualizar usuário. Tente novamente.', 'Erro');
            }
        });
    });

    $(document).on('click', '#botao-guiches', function () {
        const originalInput = document.getElementById('input-guiches');

        const newInput = document.createElement('input');
        newInput.setAttribute('type', 'number');
        newInput.classList.add('form-control');
        newInput.style.marginTop = '10px';

        originalInput.insertAdjacentElement('afterend', newInput);
    });

    $(document).on('click', '#botao-materia', function () {
        const nomeMateria = document.getElementById('input-materia').value;
        const inputsGuiches = document.querySelectorAll('#guiches input[type="number"]');
        const valoresGuiches = []

        inputsGuiches.forEach(input => {
            const valor = parseInt(input.value, 10);
            if (!isNaN(valor) && valor !== null && valor !== '') {
                valoresGuiches.push(valor);
            }
        })

        console.log("Matéria:", nomeMateria);
        console.log("Guichês:", valoresGuiches);

        $.ajax({
            url: '../inventario/api/controle_fila.api.php',
            type: 'POST',
            data: {
                'adicionarMateria': 's',
                nomeMateria: nomeMateria,
            },
            success: function () {
                toastr.success('Matéria adicionada!');
                setTimeout(function () {
                    location.reload();
                }, 2000);
            }
        });
    });


});