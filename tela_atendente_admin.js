document.addEventListener("DOMContentLoaded", function () {
    function carregarFila() {
        $.ajax({
            type: 'POST',
            url: '../inventario/api/tela_atendente_admin.api.php',
            data: {
                'listarFila': 's'
            },
            dataType: 'html',
            success: function (data) {
                $('#tabela_fila').html(data);
            }
        });
    }

    setInterval(carregarFila, 5000);

    $(document).ready(function () {
        carregarFila();

        $("#pesquisar").on("keyup", function () {
            const value = $(this).val().toLowerCase();
            $("#tabela_fila tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

    });

    $(document).on('click', '#botao_atualizar_fila', function () {
        $('#pesquisar').val('');
        carregarFila();
    });
});
