<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Cadastrar consulta</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create">
      <div class="form-group">
        <label for="nome_tutor">Nome do Tutor:</label>
        <input type="text" class="form-control" id="nome_tutor" name="nome_tutor" placeholder="Digite o nome do tutor" required>
      </div>
      <div class="form-group">
        <label for="telefone_tutor">Telefone do Tutor:</label>
        <input type="text" class="form-control" id="telefone_tutor" name="telefone_tutor" placeholder="Digite o telefone" required>
      </div>
      <div class="form-group">
        <label for="nome_pet">Nome do Pet:</label>
        <input type="text" class="form-control" id="nome_pet" name="nome_pet" placeholder="Digite o nome do pet" required>
      </div>
      <div class="form-group">
        <label for="especie">Espécie:</label>
        <input type="text" class="form-control" id="especie" name="especie" placeholder="Ex: Cachorro, Gato" required>
      </div>
      <div class="form-group">
        <label for="raca">Raça:</label>
        <input type="text" class="form-control" id="raca" name="raca" placeholder="Digite a raça" required>
      </div>
      
      <div class="form-group">
        <label for="idade_pet">Idade do Pet:</label>
        <input type="number" class="form-control" id="idade_pet" name="idade_pet" placeholder="Digite a idade" required>
      </div>
      <div class="form-group">
        <label for="data_consulta">Data da Consulta:</label>
        <input type="date" class="form-control" id="data_consulta" name="data_consulta" placeholder="Digite a Data da consulta" required>
      </div>
      <div class="form-group">
        <label for="objetivo_da_consulta">Objetivo da consulta:</label>
        <textarea type="text" class="form-control" id="objetivo_da_consulta" name="objetivo_da_consulta" placeholder="Descreva o motivo da consulta" rows="3" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>



