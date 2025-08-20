<?php
require '../../configuration.php';
require "../connect_db.php";
require "../verificar_login.php"; 
session_start(); // Inicia a sessão

// Função para verificar se a unidade está definida na sessão (copiada do seu outro arquivo)
function verificarUnidadeSessao() {
    if (!isset($_SESSION['unidade']) || empty($_SESSION['unidade'])) {
        echo json_encode(["erro" => true, "mensagem" => "Erro: Unidade não definida. Faça login novamente."]);
        exit;
    }
    return $_SESSION['unidade'];
}

if (isset($_POST['listarFila']) && isset($_POST['materia'])) {
    $unidade_logada = verificarUnidadeSessao();
    $materiaFiltrada = $_POST['materia'];
    
    // MODIFICADO: Adicionado filtro por unidade
    $sql = 'SELECT * FROM fila_teste WHERE materia = :materia AND unidade_organizacional = :unidade ORDER BY id_atendimento ASC';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':materia', $materiaFiltrada);
    $stmt->bindParam(':unidade', $unidade_logada);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($rows)) {
        echo "<tr><td colspan='6'><h5 class='text-center'>Nenhum usuário esperando nesta matéria</h5></td></tr>";
        exit;
    }
    
    // O resto do código que gera o HTML da tabela continua igual...
    foreach ($rows as $row) {
        $preferencial = '';
    
        switch ($row["preferencial"]) {
            case "nao": $preferencial = "Comum"; break;
            case "prioridade-legal": $preferencial = "Prioridade legal"; break;
            case "prioridade-80": $preferencial = "Prioridade especial"; break;
            case "advogado": $preferencial = "Advogado"; break;
            case "rechamada": $preferencial = "Rechamada"; break;
            default: $preferencial = htmlspecialchars($row["preferencial"]);
        }
    
        $materiaFormatada = '';
    
        switch ($row["materia"]) {
            case "criminal": $materiaFormatada = "Criminal"; break;
            case "civel": $materiaFormatada = "Cível"; break;
            case "familia": $materiaFormatada = "Família"; break;
            case "fazenda": $materiaFormatada = "Fazenda"; break;
            case "jec": $materiaFormatada = "JEC"; break;
            case 'jecrim': $materiaFormatada = 'JECRIM'; break;
            case 'infancia_juventude': $materiaFormatada = 'Infância e Juventude'; break;
            case 'orfaos_sucessoes': $materiaFormatada = 'Órfãos e Sucessões'; break;
            case 'violencia_domestica': $materiaFormatada = 'Violência Doméstica'; break;
            default: $materiaFormatada = htmlspecialchars($row["materia"]);
        }

        echo "<tr" . (($preferencial !== "Comum") ? " style='background-color: #ffd86b'" : "") . ">";
        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["senha"]) . "</td>";
        echo "<td" . (($preferencial !== "Comum") ? " style='font-weight: bold;'>" : ">"). $preferencial . "</td>";
        echo "<td>" . $materiaFormatada . "</td>";
        echo "<td><select name='guiches' id='guiches' class='form-control'>
                    <option value='default'>Selecione o seu guichê</option>
                    <option value='01'>01</option><option value='02'>02</option><option value='03'>03</option><option value='04'>04</option><option value='05'>05</option><option value='06'>06</option><option value='07'>07</option><option value='08'>08</option><option value='09'>09</option><option value='10'>10</option><option value='12'>12</option><option value='13'>13</option><option value='14'>14</option><option value='15'>15</option><option value='16'>16</option><option value='17'>17</option><option value='18'>18</option><option value='19'>19</option><option value='20'>20</option>
                </select>
            </td>";
        echo "<td><center><button class='btn btn-success' id='botao_chamar' 
        data-toggle='modal' data-target='#modal_chamar' 
        data-id='" . $row["id_atendimento"] . "'
        data-nome='" . htmlspecialchars($row["nome"], ENT_QUOTES) . "'
        data-senha='" . htmlspecialchars($row["senha"], ENT_QUOTES) . "'
        data-preferencial='" . htmlspecialchars($row["preferencial"], ENT_QUOTES) . "'
        data-materia='" . htmlspecialchars($row["materia"], ENT_QUOTES) . "'>Chamar</button></center></td>";
        echo "</tr>";
    }
    exit;
}

if (isset($_POST['chamarAtendimento'])) {
    // Este bloco apenas monta o HTML do modal, não precisa de filtro.
    // O código original pode ser mantido.
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $preferencial = $_POST['preferencial']; 
    $materia = $_POST['materia'];
    $guiche = $_POST['guiche'];

    try {
        echo "
            <form id='form_atendimento'>
                <input type='hidden' id='input-atendimento-id' value='". htmlspecialchars($id, ENT_QUOTES) ."'>
                <div class='form-group'><label>Nome:</label><input disabled type='text' id='input-atendimento-nome' class='form-control' value='". htmlspecialchars($nome, ENT_QUOTES) ."'></div>
                <div class='form-group'><div class='row'>
                    <div class='col-xs-4'><label>Senha:</label><input disabled type='text' name='input-atendimento-senha' class='form-control' id='input-atendimento-senha' value='". htmlspecialchars($senha, ENT_QUOTES) ."'></div>
                    <div class='col-xs-8'><label>Preferência:</label><input disabled type='text' id='input-atendimento-preferencia' class='form-control' value='". htmlspecialchars($preferencial, ENT_QUOTES) ."'></div>
                </div></div>
                <div class='form-group'><label>Matéria:</label><input disabled type='text' id='input-atendimento-materia' name='input-atendimento-materia' class='form-control' value='". htmlspecialchars($materia, ENT_QUOTES) ."'></div>
                <div class='form-group'><label>Guichê:</label><input disabled type='text' id='input-atendimento-guiche' name='input-atendimento-guiche' class='form-control' value='". htmlspecialchars($guiche, ENT_QUOTES) ."'></div>
                <div class='form-group'>
                    <div class='checkbox'>
                        <label>
                            <input type='checkbox' id='chamada-sigilosa'> 
                            <strong>Atendimento Sigiloso (não exibir o nome na tela)</strong>
                        </label>
                    </div>
                </div>
            </form>";

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Erro ao chamar o atendimento: " . $e->getMessage();
    }
}

if (isset($_POST['iniciarAtendimento'])) {
    $unidade_logada = verificarUnidadeSessao();
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $guiche = $_POST['guiche'];
    $status_atendimento = ($_POST['sigiloso'] === 'true') ? 'atendido-sigiloso' : 'atendido';

    try {
        $conn->beginTransaction();

        // MODIFICADO: Busca o atendimento na fila da unidade correta
        $stmtSelect = $conn->prepare("SELECT * FROM fila_teste WHERE nome = :nome AND senha = :senha AND unidade_organizacional = :unidade");
        $stmtSelect->bindParam(':nome', $nome);
        $stmtSelect->bindParam(':senha', $senha);
        $stmtSelect->bindParam(':unidade', $unidade_logada);
        $stmtSelect->execute();
        $atendimento = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        if ($atendimento) {
            // MODIFICADO: Insere a unidade no relatório
            $stmtInsertHistorico = $conn->prepare(
                "INSERT INTO fila_relatorios (nome, senha, materia, preferencial, guiche, dataHora_atendimento, status_atendimento, unidade_organizacional)
                 VALUES (:nome, :senha, :materia, :preferencial, :guiche, CURRENT_TIMESTAMP, :status_atendimento, :unidade)"
            );
            // ... binds ...
            $stmtInsertHistorico->bindParam(':nome', $atendimento['nome']);
            $stmtInsertHistorico->bindParam(':senha', $atendimento['senha']);
            $stmtInsertHistorico->bindParam(':materia', $atendimento['materia']);
            $stmtInsertHistorico->bindParam(':preferencial', $atendimento['preferencial']);
            $stmtInsertHistorico->bindParam(':guiche', $guiche);
            $stmtInsertHistorico->bindParam(':status_atendimento', $status_atendimento);
            $stmtInsertHistorico->bindParam(':unidade', $unidade_logada);
            $stmtInsertHistorico->execute();

            // MODIFICADO: Atualiza o histórico da unidade correta
            $stmtUpdate = $conn->prepare(
                "UPDATE fila_historico SET dataHora_atendimento = CURRENT_TIMESTAMP, status_atendimento = :status_atendimento, guiche = :guiche
                 WHERE nome = :nome AND senha = :senha AND unidade_organizacional = :unidade"
            );
            // ... binds ...
            $stmtUpdate->bindParam(':guiche', $guiche);
            $stmtUpdate->bindParam(':status_atendimento', $status_atendimento);
            $stmtUpdate->bindParam(':nome', $nome);
            $stmtUpdate->bindParam(':senha', $senha);
            $stmtUpdate->bindParam(':unidade', $unidade_logada);
            $stmtUpdate->execute();
            
            // MODIFICADO: Deleta da fila da unidade correta
            $stmtDelete = $conn->prepare("DELETE FROM fila_teste WHERE nome = :nome AND senha = :senha AND unidade_organizacional = :unidade");
            $stmtDelete->bindParam(':nome', $nome);
            $stmtDelete->bindParam(':senha', $senha);
            $stmtDelete->bindParam(':unidade', $unidade_logada);
            $stmtDelete->execute();
            
            $conn->commit();
            echo json_encode(["erro" => false, "mensagem" => "Atendimento finalizado!"]);

        } else {
            $conn->rollBack();
            echo json_encode(["erro" => true, "mensagem" => "Erro: Usuário não encontrado na fila desta unidade."]);
        }

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Erro: " . $e->getMessage();
    }
}

if (isset($_POST['usuarioAusente'])) {
    $unidade_logada = verificarUnidadeSessao();
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $guiche = $_POST['guiche'];

    try {
        $conn->beginTransaction();

        // MODIFICADO: Deleta da fila da unidade correta
        $stmtDelete = $conn->prepare("DELETE FROM fila_teste WHERE nome = :nome AND senha = :senha AND unidade_organizacional = :unidade");
        $stmtDelete->bindParam(':nome', $nome);
        $stmtDelete->bindParam(':senha', $senha);
        $stmtDelete->bindParam(':unidade', $unidade_logada);
        $stmtDelete->execute();

        // MODIFICADO: Atualiza o histórico da unidade correta
        $stmtUpdate = $conn->prepare(
            "UPDATE fila_historico SET dataHora_atendimento = CURRENT_TIMESTAMP, status_atendimento = 'ausente', guiche = :guiche
             WHERE nome = :nome AND senha = :senha AND unidade_organizacional = :unidade"
        );
        $stmtUpdate->bindParam(':guiche', $guiche);
        $stmtUpdate->bindParam(':nome', $nome);
        $stmtUpdate->bindParam(':senha', $senha);
        $stmtUpdate->bindParam(':unidade', $unidade_logada);
        $stmtUpdate->execute();

        $conn->commit();
        echo "Usuário ausente!";
    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Erro ao ausentar usuário: " . $e->getMessage();
    }
}

if (isset($_POST['esvaziarFila'])) {
    $unidade_logada = verificarUnidadeSessao();
    $materia = $_POST['materia'];

    try {
        // MODIFICADO: Deleta da fila apenas os da matéria e unidade corretas
        $stmtDelete = $conn->prepare("DELETE FROM fila_teste WHERE materia = :materia AND unidade_organizacional = :unidade");
        $stmtDelete->bindParam(':materia', $materia);
        $stmtDelete->bindParam(':unidade', $unidade_logada);
        $stmtDelete->execute();
        
        echo "Fila esvaziada com sucesso!";
    } catch (PDOException $e) {
        echo "Erro ao esvaziar a fila: " . $e->getMessage();
    }
}
?>