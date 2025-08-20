<?php
require '../../configuration.php';
require "../connect_db.php";
require "../verificar_login.php"; 

if (isset($_POST['listarFila'])) {
    $sql = 'SELECT * FROM fila_teste ORDER BY id_atendimento ASC';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':materia', $materiaFiltrada);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($rows)) {
        echo "<tr><td colspan='4'><h5 class='text-center'>Nenhum usuário esperando</h5></td></tr>";
        exit;
    }
    
    foreach ($rows as $row) {
        $preferencial = '';
    
        switch ($row["preferencial"]) {
            case "nao":
                $preferencial = "Comum";
                break;
            case "prioridade-legal":
                $preferencial = "Prioridade legal";
                break;
            case "prioridade-80":
                $preferencial = "Prioridade especial";
                break;
            case "advogado":
                $preferencial = "Advogado";
                break;
            case "rechamada":
                $preferencial = "Rechamada";
                break;
            default:
                $preferencial = htmlspecialchars($row["preferencial"]);
        }
    
        $materiaFormatada = '';
    
        switch ($row["materia"]) {
            case "criminal":
                $materiaFormatada = "Criminal";
                break;
            case "civel":
                $materiaFormatada = "Cível";
                break;
            case "familia":
                $materiaFormatada = "Família";
                break;
            case "fazenda":
                $materiaFormatada = "Fazenda";
                break;
            case "jec":
                $materiaFormatada = "JEC";
                break;
            case 'jecrim':
                $materiaFormatada = 'JECRIM';
                break;
            case 'infancia_juventude':
                $materiaFormatada = 'Infância e Juventude';
                break;
            case 'orfaos_sucessoes':
                $materiaFormatada = 'Órfãos e Sucessões';
                break;
            case 'violencia_domestica':
                $materiaFormatada = 'Violência Doméstica';
                break;
            default:
                $materiaFormatada = htmlspecialchars($row["materia"]);
        }


        echo "<tr" . (($preferencial !== "Comum") ? " style='background-color: #fad366'" : "") . ">";
        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["senha"]) . "</td>";
        echo "<td" . (($preferencial !== "Comum") ? " style='font-weight: bold;'>" : ">"). $preferencial . "</td>";
        echo "<td>" . $materiaFormatada . "</td>";
        echo "</tr>";
    }
    exit;
}

?>