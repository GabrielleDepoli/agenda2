<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php if(isset($printMsg) && $printMsg != ''): ?>
      <p id="msg"><?= $printMsg ?></p>
    <?php endif; ?>
    <h1 id="main-title"></h1>Consultas da Clínica Veterinária</h1>
    <?php if(count($agendas_veterinaria) > 0): ?>
      <table class="table" id="agenda_veterinaria-table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nome do Tutor</th>
            <th scope="col">Telefone</th>
            <th scope="col">Nome do Pet</th>
            <th scope="col">Espécie</th>
            <th scope="col">Raça</th>
            <th scope="col">Idade do Pet</th>
            <th scope="col">Data da Consulta</th>
            <th scope="col">Objetivo da Consulta</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($agendas_veterinaria as $consulta): ?>
            <tr>
              <td scope="row" class="col-id"><?= $consulta["id"] ?></td>
              <td><?= ($consulta["nome_tutor"]) ?></td>
              <td><?= ($consulta["telefone_tutor"]) ?></td>
              <td><?= ($consulta["nome_pet"]) ?></td>
              <td><?= ($consulta["especie"]) ?></td>
              <td><?= ($consulta["raca"]) ?></td>
              <td><?= ($consulta["idade_pet"]) ?></td>
              <td><?= ($consulta["data_consulta"]) ?></td>
              <td><?= ($consulta["objetivo_da_consulta"]) ?></td>
              <td class="actions">
              
                <a href="<?= $BASE_URL ?>show.php?id=<?= $consulta["id"] ?>"><i class="fas fa-eye check-icon"></i></a>
                <a href="<?= $BASE_URL ?>edit.php?id=<?= $consulta["id"] ?>"><i class="far fa-edit edit-icon"></i></a>
                <form class="delete-form" action="<?= $BASE_URL ?>/config/process.php" method="POST">
                  <input type="hidden" name="type" value="delete">
                  <input type="hidden" name="id" value="<?= $consulta["id"] ?>">
                  <button type="submit" class="delete-btn"><i class="fas fa-times delete-icon"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>  
      <p id="empty-list-text">Ainda não há consultas na sua agenda, <a href="<?= $BASE_URL ?>create.php">clique aqui para adicionar</a>.</p>
    <?php endif; ?>
  </div>
<?php
  include_once("templates/footer.php");
?>

