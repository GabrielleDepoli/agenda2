<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar Consulta Veterinária</h1>

    <form id="edit-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $agenda_veterinaria['id'] ?>">

      <div class="form-group">
        <label for="nome_tutor">Nome do Tutor:</label>
        <input type="text" class="form-control" id="nome_tutor" name="nome_tutor"
               placeholder="Digite o nome do Tutor"
               value="<?= $agenda_veterinaria['nome_tutor'] ?>" required>
      </div>

      <div class="form-group">
        <label for="telefone_tutor">Telefone do Tutor:</label>
        <input type="text" class="form-control" id="telefone_tutor" name="telefone_tutor"
               placeholder="Digite o telefone do Tutor"
               value="<?= $agenda_veterinaria['telefone_tutor'] ?>" required>
      </div>

      <div class="form-group">
        <label for="nome_pet">Nome do Pet:</label>
        <input type="text" class="form-control" id="nome_pet" name="nome_pet"
               placeholder="Digite o nome do seu pet"
               value="<?= $agenda_veterinaria['nome_pet'] ?>" required>
      </div>

      <div class="form-group">
        <label for="especie">Espécie:</label>
        <input type="text" class="form-control" id="especie" name="especie"
               placeholder="Ex: Cachorro, Gato"
               value="<?= $agenda_veterinaria['especie'] ?>" required>
      </div>

      <div class="form-group">
        <label for="raca">Raça:</label>
        <input type="text" class="form-control" id="raca" name="raca"
               placeholder="Escreva qual é a raça do seu pet"
               value="<?= $agenda_veterinaria['raca'] ?>" required>
      </div>

      <div class="form-group">
        <label for="idade_pet">Idade do Pet:</label>
        <input type="number" class="form-control" id="idade_pet" name="idade_pet"
               placeholder="Escreva a idade em anos do seu pet"
               value="<?= $agenda_veterinaria['idade_pet'] ?>" required>
      </div>

      <div class="form-group">
        <label for="data_consulta">Data da Consulta:</label>
        <input type="date" class="form-control" id="data_consulta" name="data_consulta"
               value="<?= $agenda_veterinaria['data_consulta'] ?>" required>
      </div>

      <div class="form-group">
        <label for="objetivo_da_consulta">Objetivo da Consulta:</label>
        <textarea class="form-control" id="objetivo_da_consulta" name="objetivo_da_consulta"
                  rows="3" placeholder="Descreva o motivo da consulta"
                  required><?= $agenda_veterinaria['objetivo_da_consulta'] ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
  </div>

<?php
  include_once("templates/footer.php");
?>





