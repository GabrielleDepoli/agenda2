<?php

  session_start();

  include_once("connection.php");
  include_once("url.php");

  $data = $_POST;

  // MODIFICAÇÕES NO BANCO
  if(!empty($data)) {

    // Criar consulta
    if($data["type"] === "create") {

    $nome_tutor = $data["nome_tutor"];
    $telefone_tutor = $data["telefone_tutor"];
    $nome_pet = $data["nome_pet"];
    $especie = $data["especie"];
    $raca = $data["raca"];
    $idade_pet = $data["idade_pet"];
    $data_consulta = $data["data_consulta"];
    $objetivo_da_consulta = $data["objetivo_da_consulta"];


      $query = "INSERT INTO agenda_veterinaria 
      (nome_tutor, telefone_tutor, nome_pet, especie, raca, idade_pet, data_consulta, objetivo_da_consulta)
      VALUES
      (:nome_tutor, :telefone_tutor, :nome_pet, :especie, :raca, :idade_pet, :data_consulta, :objetivo_da_consulta)";

      $stmt = $conn->prepare($query);

     $stmt->bindParam(":nome_tutor", $nome_tutor);
  $stmt->bindParam(":telefone_tutor", $telefone_tutor);
  $stmt->bindParam(":nome_pet", $nome_pet);
  $stmt->bindParam(":especie", $especie);
  $stmt->bindParam(":raca", $raca);
  $stmt->bindParam(":idade_pet", $idade_pet);
  $stmt->bindParam(":data_consulta", $data_consulta);
  $stmt->bindParam(":objetivo_da_consulta", $objetivo_da_consulta);
     try {
      $stmt->execute();
      $_SESSION["msg"] = "Consulta criada com sucesso!";
    } catch (PDOException $e) {
      echo "Erro: " . $e->getMessage();
    }

  } else if ($data["type"] === "edit") {

    $id = $data["id"];
    $nome_tutor = $data["nome_tutor"];
    $telefone_tutor = $data["telefone_tutor"];
    $nome_pet = $data["nome_pet"];
    $especie = $data["especie"];
    $raca = $data["raca"];
    $idade_pet = $data["idade_pet"];
    $data_consulta = $data["data_consulta"];
    $objetivo_da_consulta = $data["objetivo_da_consulta"];

    $query = "UPDATE agenda_veterinaria SET 
      nome_tutor = :nome_tutor,
      telefone_tutor = :telefone_tutor,
      nome_pet = :nome_pet,
      especie = :especie,
      raca = :raca,
      idade_pet = :idade_pet,
      data_consulta = :data_consulta,
      objetivo_da_consulta = :objetivo_da_consulta
      WHERE id = :id";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":nome_tutor", $nome_tutor);
    $stmt->bindParam(":telefone_tutor", $telefone_tutor);
    $stmt->bindParam(":nome_pet", $nome_pet);
    $stmt->bindParam(":especie", $especie);
    $stmt->bindParam(":raca", $raca);
    $stmt->bindParam(":idade_pet", $idade_pet);
    $stmt->bindParam(":data_consulta", $data_consulta);
    $stmt->bindParam(":objetivo_da_consulta", $objetivo_da_consulta);

    try {
      $stmt->execute();
      $_SESSION["msg"] = "Consulta atualizada com sucesso!";
    } catch (PDOException $e) {
      echo "Erro: " . $e->getMessage();
    }

  } else if ($data["type"] === "delete") {

    $id = $data["id"];

    $query = "DELETE FROM agenda_veterinaria WHERE id = :id";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);

    try {
      $stmt->execute();
      $_SESSION["msg"] = "Consulta removida com sucesso!";
    } catch (PDOException $e) {
      echo "Erro: " . $e->getMessage();
    }
  }

  // Redirecionar para o início
  header("Location:" . $BASE_URL . "../index.php");

} else {

  $id;

  if (!empty($_GET)) {
    $id = $_GET["id"];
  }

  // Buscar uma consulta
  if (!empty($id)) {
    $query = "SELECT * FROM agenda_veterinaria WHERE id = :id";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    $agenda_veterinaria = $stmt->fetch();

  } else {

    // Buscar todas as consultas
    $consultas = [];

    $query = "SELECT * FROM agenda_veterinaria ORDER BY data_consulta DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    $agendas_veterinaria = $stmt->fetchAll();
  }
}

// Fechar conexão
$conn = null;
?>


   