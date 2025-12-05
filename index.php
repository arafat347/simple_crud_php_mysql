<?php
require_once 'db.php';

// fetch all products
$result = $mysqli->query("SELECT * FROM products ORDER BY id DESC");
$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->free();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Simple CRUD - Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1 class="mb-4">Products — Simple CRUD (PHP + MySQL)</h1>

    <div class="row">
      <div class="col-md-5">
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Add product</h5>
            <form action="create.php" method="post">
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input required name="name" type="text" class="form-control" placeholder="Product name">
              </div>
              <div class="mb-3">
                <label class="form-label">Price</label>
                <input required name="price" type="number" step="0.01" class="form-control" placeholder="0.00">
              </div>
              <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input required name="quantity" type="number" class="form-control" placeholder="0">
              </div>
              <button class="btn btn-primary" type="submit">Add</button>
            </form>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h6>Notes</h6>
            <ul>
              <li>Built with PHP + MySQL (mysqli).</li>
              <li>Use XAMPP to run on localhost.</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-7">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product list</h5>
            <?php if (count($products) === 0): ?>
              <p>No products yet.</p>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Price</th>
                      <th>Qty</th>
                      <th>Added</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($products as $p): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($p['id']); ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo number_format($p['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($p['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($p['created_at']); ?></td>
                        <td>
                          <a class="btn btn-sm btn-secondary" href="edit.php?id=<?php echo $p['id']; ?>">Edit</a>
                          <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this product?');">Delete</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
