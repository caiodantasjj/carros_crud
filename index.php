<?php
require_once 'db.php';

// Consulta todos os carros do banco
$stmt = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
$cars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>CRUD de Carros</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 900px;
      margin: 30px auto;
      padding: 0 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }
    th {
      background: #f4f4f4;
    }
    a.button {
      display: inline-block;
      padding: 6px 10px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
      margin-right: 6px;
    }
    a.danger {
      background: #dc3545;
    }
  </style>
</head>
<body>
  <h1>Cadastro de Carros</h1>
  <a class="button" href="create.php">+ Novo Carro</a>

  <?php if (count($cars) === 0): ?>
    <p>Nenhum carro cadastrado ainda.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Ano</th>
          <th>Cor</th>
          <th>Preço (R$)</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cars as $c): ?>
          <tr>
            <td><?php echo htmlspecialchars($c['id']); ?></td>
            <td><?php echo htmlspecialchars($c['brand']); ?></td>
            <td><?php echo htmlspecialchars($c['model']); ?></td>
            <td><?php echo htmlspecialchars($c['year']); ?></td>
            <td><?php echo htmlspecialchars($c['color']); ?></td>
            <td><?php echo number_format($c['price'], 2, ',', '.'); ?></td>
            <td>
              <a class="button" href="edit.php?id=<?php echo $c['id']; ?>">Editar</a>
              <a class="button danger" href="delete.php?id=<?php echo $c['id']; ?>" onclick="return confirm('Deseja realmente excluir este carro?');">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>