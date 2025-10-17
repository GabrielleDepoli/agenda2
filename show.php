<?php
  include_once("templates/header.php");
?>
  <div class="container" id="view-agenda_veterinaria-container"> 
    <?php include_once("templates/backbtn.html"); ?>
   <h1 id="main-title"><?= ($agenda_veterinaria["nome_pet"]) ?></h1>
    <p class="bold">Tutor:</p>
    <p class="form-control"><?= ($agenda_veterinaria["nome_tutor"]) ?></p>
    <p class="bold">Telefone do Tutor:</p>
    <p class="form-control"><?= ($agenda_veterinaria["telefone_tutor"]) ?></p>
    <p class="bold">Espécie:</p>
    <p class="form-control"><?= ($agenda_veterinaria["especie"]) ?></p>
    <p class="bold">Raça:</p>
    <p class="form-control"><?= ($agenda_veterinaria["raca"]) ?></p>
    <p class="bold">Idade do Pet:</p>
    <p class="form-control"><?= ($agenda_veterinaria["idade_pet"]) ?> anos</p>
    <p class="bold">Data da Consulta:</p>
    <p class="form-control"><?= date('d/m/Y', strtotime($agenda_veterinaria["data_consulta"])) ?></p>
    <p class="bold">Objetivo da Consulta:</p>
    <textarea type="text" class="form-control" id="objetivo_da_consulta" name="objetivo_da_consulta" rows="3"><?= $agenda_veterinaria['objetivo_da_consulta'] ?></textarea>
  </div>
<?php
  include_once("templates/footer.php");
?>


