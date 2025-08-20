<?php

require '../../configuration.php';
require "../connect_db.php";
require "../verificar_login.php"; 
session_start(); 

date_default_timezone_set('America/Sao_Paulo');

function formatarDataBrasileira($dataISO) {
    $timestamp = strtotime($dataISO);
    if ($timestamp) {
        return date('d/m/Y', $timestamp); 
    }
    return $dataISO;
}

function verificarUnidadeSessao() {
    if (!isset($_SESSION['unidade']) || empty($_SESSION['unidade'])) {
        echo json_encode([
            "erro" => true,
            "mensagem" => "Erro: Unidade não definida na sessão. Faça login novamente."
        ]);
        exit;
    }
    return $_SESSION['unidade'];
}

if (isset($_POST['listarusuariosfila'])) {
    
    try{
        $unidade_logada = verificarUnidadeSessao();
        
        $sql = 'SELECT * FROM usuarios_forum WHERE unidade_organizacional = :unidade ORDER BY data_atualizacao DESC';
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':unidade', $unidade_logada);
        
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) {
            echo "<tr><td colspan='7'><h5 class='text-center'>Nenhum usuário cadastrado para esta unidade</h5></td></tr>";
            exit;
        }

        foreach ($rows as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["documento"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["telefone"]) . "</td>";
            echo "<td>   <select id='tipo_preferencia' class='form-control'>
                <option value='nao'>Não</option>
                <option value='advogado'>Advogado</option>
                <option value='prioridade-legal'>Prioridade Legal</option>
                <option value='prioridade-80'>Pessoa com mais de 80 anos</option>
                <option value='rechamada'>Rechamada</option>
                </select>
                </td>";
            echo "
                <td>
                    <select class='form-control' id = 'selecionar_assunto'>
                        <option value='default' selected>Selecionar Matéria</option>
                        <option value='criminal'>Criminal</option>
                        <option value='civel'>Cível</option>
                        <option value='familia'>Família</option>
                        <option value='fazenda'>Fazenda</option>
                        <option value='jec'>JEC</option>
                        <option value='jecrim'>JECRIM</option>
                        <option value='violencia_domestica'>Violência Doméstica</option>
                        <option value='orfaos_sucessoes'>Órfãos e Sucessões</option>
                        <option value='infancia_juventude'>Infância e Juventude</option>
                    </select>
                </td>";

            echo "
                <td>
                    <div class='btn-group' style='display:flex; align-items:center; justify-content:center;'>
                        <button class='btn btn-success' id ='botao_adicionar' data-id='" . $row["id"] . "'><span class='fa fa-plus'></span> Adicionar</button>
                        <button class='btn btn-primary' id = 'botao_modal_atualizar' data-toggle='modal' data-target= '#modal_atualizar_cadastro2' data-id='" . $row["id"] . "'><span class='fa fa-pen'></span> Editar</button>
                    </div>
                </td>";

            echo "</tr>";
        }
        exit;
    }
    catch (PDOException $e) {
        echo "<tr><td colspan='7'><pre>Erro no banco de dados: " . htmlspecialchars($e->getMessage()) . "</pre></td></tr>";

        error_log("Erro PDO em listarusuariosfila: " . $e->getMessage());
        exit;
    } catch (Exception $e) {
        echo "<tr><td colspan='7'><pre>Erro geral: " . htmlspecialchars($e->getMessage()) . "</pre></td></tr>";
        error_log("Erro geral em listarusuariosfila: " . $e->getMessage());
        exit;
    }
}

if (isset($_POST['listarusuariosatualizar'])) {
    $unidade_logada = verificarUnidadeSessao();
    
    $sql = 'SELECT * FROM usuarios_forum WHERE unidade_organizacional = :unidade ORDER BY data_atualizacao DESC';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':unidade', $unidade_logada);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["documento"]) . "</td>";
        echo "<td>" . htmlspecialchars(formatarDataBrasileira($row["data_nascimento"])) . "</td>";
        echo "<td>" . htmlspecialchars($row["telefone"]) . "</td>";
        echo "<td>
                <button class='btn btn-primary' id = 'botao_modal_atualizar' data-toggle='modal' data-target= '#modal_atualizar_cadastro2' data-id='" . $row["id"] . "'>Atualizar</button>
              </td>";
        echo "</tr>";
    }
    exit;
}

if (isset($_POST['cadastro'])) {

    $nome = $_POST['nome'];
    $tipo_documento = $_POST['tipo_documento'];
    $documento = $_POST['documento'];
    $telefone = $_POST['telefone'];
    
    $unidade_logada = verificarUnidadeSessao();

    try {
        $stmt = $conn->prepare("INSERT INTO usuarios_forum (
            nome, tipo_documento, documento, telefone, unidade_organizacional
        ) VALUES (:nome, :tipo_documento, :documento, :telefone, :unidade)");

        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':tipo_documento', $tipo_documento);
        $stmt->bindParam(':documento', $documento);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':unidade', $unidade_logada);

        $stmt->execute();

        echo "Usuário cadastrado com sucesso!";
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}

if (isset($_POST['atualizarusuario'])) {
    $unidade_logada = verificarUnidadeSessao();
    $id_usuario = $_POST['id_usuario'];

    $sql = 'SELECT * FROM usuarios_forum WHERE id = :id_usuario AND unidade_organizacional = :unidade';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_usuario', $id_usuario);
    $stmt->bindParam(':unidade', $unidade_logada);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        echo '
        <form id="form_atualizar_usuario" method="POST">
            <input type="hidden" name="id_usuario_atualizar" id="id_usuario_atualizar" value="' . htmlspecialchars($usuario['id']) . '">
    
            <div class="form-group">
            <label for="nome_usuario_atualizar">Nome:<span style="color: red;">*</span></label>
                <input type="text" name="nome_usuario_atualizar" id="nome_usuario_atualizar" class="form-control" value="' . htmlspecialchars($usuario['nome']) . '">
            </div>
    
            <div class="form-group">
                <label for="input-documento-usuario">Documento:</label>
                <div class="row">
                    <div class="col-xs-4">
                        <select name="tipo_documento_usuario_atualizar" id="tipo_documento_usuario_atualizar" class="form-control">
                            <option value="rg" ' . ($usuario["tipo_documento"] === "rg" ? "selected" : "") . '>RG</option>
                            <option value="cpf" ' . ($usuario["tipo_documento"] === "cpf" ? "selected" : "") . '>CPF</option>
                            <option value="cnpj" ' . ($usuario["tipo_documento"] === "cnpj" ? "selected" : "") . '>CNPJ</option>
                        </select>
                    </div>
                    <div class="col-xs-8">
                        <input type="text" name="documento" id="documento_usuario_atualizar" class="form-control" value="' . htmlspecialchars($usuario["documento"]) . '">
                    </div>
                </div>
            </div>
    
            <div class="form-group">
                <label for="telefone_usuario_atualizar"><b>Telefone:</b></label>
                <input type="text" name="telefone" id="telefone_usuario_atualizar" class="form-control" value="' . htmlspecialchars($usuario["telefone"]) . '">
            </div>
        </form>';
    } else {
        echo '<p class="text-danger">Usuário não encontrado ou você não tem permissão para editá-lo.</p>';
    }
    
}

if (isset($_POST['atualizarusuarioModal'])) {
    $unidade_logada = verificarUnidadeSessao();
    $id_usuario = $_POST['id_usuario'];
    $nome = $_POST['nome'];
    $tipo_documento = $_POST['tipo_documento'];
    $documento = $_POST['documento'];
    $telefone = $_POST['telefone'];

    try {
        $stmt = $conn->prepare("UPDATE usuarios_forum SET
        nome = :nome,
        tipo_documento = :tipo_documento,
        documento = :documento,
        telefone = :telefone
        WHERE id = :id_usuario AND unidade_organizacional = :unidade");

        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':tipo_documento', $tipo_documento);
        $stmt->bindParam(':documento', $documento);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':unidade', $unidade_logada);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "Usuário atualizado com sucesso!";
        } else {
            echo "Erro: Usuário não encontrado ou você não tem permissão para editá-lo.";
        }
    } 
    catch (PDOException $e) {
        echo "Erro ao atualizar: " . $e->getMessage();
    }
}

if (isset($_POST['excluirUsuario'])) {
    $unidade_logada = verificarUnidadeSessao();
    $id_usuario = $_POST['id_usuario'];

    try {
        $stmt = $conn->prepare("DELETE FROM usuarios_forum WHERE id = :id_usuario AND unidade_organizacional = :unidade");
        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->bindParam(':unidade', $unidade_logada);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "erro" => false,
                "mensagem" => "Usuário excluído com sucesso!"
            ]);
        } else {
            echo json_encode([
                "erro" => true,
                "mensagem" => "Erro: Usuário não encontrado ou você não tem permissão para excluí-lo."
            ]);
        }
    } 
    catch (PDOException $e) {
        echo json_encode([
            "erro" => true,
            "mensagem" => "Erro ao excluir: " . $e->getMessage()
        ]);
    }
}

if (isset($_POST['adicionarFila'])) {
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $materia = $_POST['assunto'];
    $preferencial = $_POST['preferencial'];
    $unidade_logada = verificarUnidadeSessao();

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO fila_teste (
            nome, senha, materia, preferencial, unidade_organizacional
        ) VALUES (:nome, :senha, :materia, :preferencial, :unidade)");

        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':materia', $materia);
        $stmt->bindParam(':preferencial', $preferencial);
        $stmt->bindParam(':unidade', $unidade_logada);
        $stmt->execute();

        $stmt2 = $conn->prepare("INSERT INTO fila_historico (
            nome, senha, materia, preferencial, dataHora_criacao, guiche, status_atendimento, unidade_organizacional
        ) VALUES (:nome, :senha, :materia, :preferencial, CURRENT_TIMESTAMP, 0, 'nao atendido', :unidade)");

        $stmt2->bindParam(':nome', $nome);
        $stmt2->bindParam(':senha', $senha);
        $stmt2->bindParam(':materia', $materia);
        $stmt2->bindParam(':preferencial', $preferencial);
        $stmt2->bindParam(':unidade', $unidade_logada);
        $stmt2->execute();

        $conn->commit();

        echo "Usuário enviado à fila com sucesso!";
    } catch (PDOException $e) {
        $conn->rollBack(); 
        echo "Erro ao enviar à fila: " . $e->getMessage();
    }
}

if (isset($_POST['consultarSenha'])) {
    $materia = $_POST['materia'];
    $unidade_logada = verificarUnidadeSessao();

    try {
        $sql = 'SELECT senha FROM fila_historico WHERE materia = :materia AND unidade_organizacional = :unidade ORDER BY dataHora_criacao DESC LIMIT 1';
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':materia', $materia);
        $stmt->bindParam(':unidade', $unidade_logada);
        $stmt->execute();
        $ultimaSenha = $stmt->fetchColumn();

        echo $ultimaSenha ?: '';
    } catch (PDOException $e) {
        echo "Erro ao consultar: " . $e->getMessage();
    }
}

if (isset($_POST['finalizarAtendimentos'])) {
    $unidade_logada = verificarUnidadeSessao();
    
    try {
        $stmt1 = $conn->prepare('DELETE FROM fila_historico WHERE unidade_organizacional = :unidade');
        $stmt1->bindParam(':unidade', $unidade_logada);
        $stmt1->execute();
        
        $stmt2 = $conn->prepare('DELETE FROM fila_teste WHERE unidade_organizacional = :unidade');
        $stmt2->bindParam(':unidade', $unidade_logada);
        $stmt2->execute();
        
        echo "Atendimentos da sua unidade finalizados, senhas zeradas!";
    } catch (PDOException $e) {
        echo "Erro ao finalizar atendimentos: " . $e->getMessage();
    }
}

if (isset($_POST['adicionarMateria'])) {
    $nomeMateria = $_POST['nomeMateria']; 
    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO materias_atendimento_forum (materia) VALUES (:nomeMateria)");
        $stmt->bindParam(':nomeMateria', $nomeMateria, PDO::PARAM_STR);
        $stmt->execute();

        $conn->commit(); 

        echo "Matéria adicionada com sucesso!";
    } catch (PDOException $e) {
        $conn->rollBack(); 
        echo "Erro ao adicionar matéria: " . $e->getMessage();
    }
}


?>