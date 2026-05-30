<?php 
    include("connection.php");

    $qry1 = "SELECT * FROM employees";
    $res = mysqli_query($conn, $qry1);
    $employees = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP WEBSITE</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
</head>
<body class="flex justify-center min-h-screen">
    <div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="text-slate-400 gap-3">
                    <tr class="text-xl text-center">
                        <th>Serial No.</th>
                        <th>Id No.</th>
                        <th class="text-slate-400">Name</th>
                        <th>Department</th>
                        <th>Mobile Number</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody class="text-center">
                    <?php foreach ($employees as $index => $employee): ?>
                    <tr class="text-xl">
                      <th><?= $index + 1 ?></th>
                      <td><?= $employee['employee_id'] ?></td>
                        <td><?= $employee['first_name'] . ' ' . $employee['last_name'] ?></td>
                        <td><?= $employee['department'] ?></td>
                        <td><?= $employee['phone'] ?></td>
                        <td>
                          <a
                              href="update.php?id=<?= $employee['employee_id'] ?>"
                              class="btn btn-info"
                          >
                              Update
                          </a>
                          <a
                              href="remove.php?id=<?= $employee['employee_id'] ?>"
                              class="btn btn-info"
                          >
                              Remove
                          </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <!-- buttons  -->
    
            <div class="m-4 text-center">
              <a href="insert.php" class="btn btn-info text-xl">Add Employee Info</a>
            </div>
        </div>
        </div>

</body>
</html>