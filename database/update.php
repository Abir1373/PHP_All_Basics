<?php
include("connection.php");

// Get employee ID from URL
$id = $_GET['id'];

// Fetch employee data
$qry = "SELECT * FROM employees WHERE employee_id = '$id'";
$res = mysqli_query($conn, $qry);
$employee = mysqli_fetch_assoc($res);

// Update employee data
if (isset($_POST['update'])) {

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $department = $_POST['department'];
    $phone = $_POST['phone'];

    $updateQry = "UPDATE employees
                  SET first_name='$first_name',
                      last_name='$last_name',
                      department='$department',
                      phone='$phone'
                  WHERE employee_id='$id'";

    mysqli_query($conn, $updateQry);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/daisyui@5"
        rel="stylesheet"
        type="text/css"
    />
</head>

<body class="flex justify-center items-center min-h-screen bg-slate-100">

    <div class="card bg-base-100 w-96 shadow-xl p-6">

        <h1 class="text-2xl font-bold text-center mb-4">
            Update Employee
        </h1>

        <form method="POST">

            <div class="mb-3">
                <label class="label">First Name</label>
                <input
                    type="text"
                    name="first_name"
                    value="<?= $employee['first_name'] ?>"
                    class="input input-bordered w-full"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="label">Last Name</label>
                <input
                    type="text"
                    name="last_name"
                    value="<?= $employee['last_name'] ?>"
                    class="input input-bordered w-full"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="label">Department</label>
                <input
                    type="text"
                    name="department"
                    value="<?= $employee['department'] ?>"
                    class="input input-bordered w-full"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="label">Phone</label>
                <input
                    type="text"
                    name="phone"
                    value="<?= $employee['phone'] ?>"
                    class="input input-bordered w-full"
                    required
                >
            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-info w-full text-white"
            >
                Update Employee
            </button>

            <a href="index.php" class="btn btn-outline w-full mt-3">
                Back
            </a>

        </form>

    </div>

</body>
</html>