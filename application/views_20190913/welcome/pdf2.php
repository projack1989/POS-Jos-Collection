<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Bordered Table</h2>
  <p>The .table-bordered class adds borders to a table:</p>            
  <table class="table table-bordered">
    <thead>
        <tr>
          <th class="short">#</th>
          <th class="normal">First Name</th>
          <th class="normal">Last Name</th>
          <th class="normal">Username</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; ?>
        <?php foreach($users as $user): ?>
          <tr>
          <td><?php echo $no; ?></td>
          <td><?php echo $user['firstname']; ?></td>
          <td><?php echo $user['lastname']; ?></td>
          <td><?php echo $user['email']; ?></td>
          </tr>
        <?php $no++; ?>
        <?php endforeach; ?>
      </tbody>
  </table>
</div>

</body>
</html>
