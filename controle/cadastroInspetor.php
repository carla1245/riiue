<?php
include 'conexao.php';

$conn->begin_transaction();

try {

    // ===== Dados do formulário =====
    $nome_tecnico = $_POST['nome_tecnico'];
    $crm = $_POST['crm'];
    $categoria_profissional = $_POST['categoria_profissional'];
    $instituicao = $_POST['instituicao'];
    $municipio = $_POST['municipio'];

    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);


    // ===== 1️⃣ Inserir inspetor =====
    $sql1 = "INSERT INTO equipe_inspecao
        (nome_tecnico, crm, categoria_profissional, instituicao, municipio)
        VALUES (?, ?, ?, ?, ?)";

    $stmt1 = $conn->prepare($sql1);
    if (!$stmt1) {
        throw new Exception($conn->error);
    }

    $stmt1->bind_param(
        "sssss",
        $nome_tecnico,
        $crm,
        $categoria_profissional,
        $instituicao,
        $municipio
    );
    $stmt1->execute();

    // ===== 2️⃣ Inserir usuário =====
    $sql2 = "INSERT INTO usuarios
        (nome, email, senha)
        VALUES (?, ?, ?)";

    $stmt2 = $conn->prepare($sql2);
    if (!$stmt2) {
        throw new Exception($conn->error);
    }

    $stmt2->bind_param(
        "sss",
        $nome_tecnico,
        $email,
        $senha
        
    );
    $stmt2->execute();

    // ===== Confirma tudo =====
    $conn->commit();

    echo "<script>alert('Inspetor e usuário cadastrados com sucesso!'); window.history.back();</script>";

} catch (Exception $e) {

    // ❌ Se algo falhar, desfaz tudo
    $conn->rollback();
    echo "Erro ao cadastrar: " . $e->getMessage();
}

$conn->close();
?>
