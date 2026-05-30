<?php
include("connection.php");

if (isset($_POST['submit'])) {

    $employee_id = $_POST['employee_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $department = $_POST['department'];
    $job_title = $_POST['job_title'];
    $salary = $_POST['salary'];
    $hire_date = $_POST['hire_date'];
    $manager_id = $_POST['manager_id'];
    $employment_status = $_POST['employment_status'];

    $qry = "INSERT INTO employees
    (
        employee_id,
        first_name,
        last_name,
        gender,
        date_of_birth,
        email,
        phone,
        address,
        department,
        job_title,
        salary,
        hire_date,
        manager_id,
        employment_status
    )
    VALUES
    (
        '$employee_id',
        '$first_name',
        '$last_name',
        '$gender',
        '$date_of_birth',
        '$email',
        '$phone',
        '$address',
        '$department',
        '$job_title',
        '$salary',
        '$hire_date',
        '$manager_id',
        '$employment_status'
    )";

    mysqli_query($conn, $qry);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Employee</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/daisyui@5"
        rel="stylesheet"
        type="text/css"
    />
</head>

<body class="bg-slate-100 min-h-screen flex justify-center items-center py-10">

<div class="card bg-base-100 shadow-xl w-[700px] p-8">

    <h1 class="text-3xl font-bold text-center mb-6">
        Add Employee
    </h1>

    <form method="POST" class="grid grid-cols-2 gap-4">

        <input
            type="text"
            name="employee_id"
            placeholder="Employee ID"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="first_name"
            placeholder="First Name"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="last_name"
            placeholder="Last Name"
            class="input input-bordered w-full"
            required
        >

        <select
            name="gender"
            class="select select-bordered w-full"
            required
        >
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <input
            type="date"
            name="date_of_birth"
            placeholder="date_of_birth"
            class="input input-bordered w-full"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="phone"
            placeholder="Phone Number"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="department"
            placeholder="Department"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="job_title"
            placeholder="Job Title"
            class="input input-bordered w-full"
            required
        >

        <input
            type="number"
            name="salary"
            placeholder="Salary"
            class="input input-bordered w-full"
            required
            >

            <input
            type="date"
            name="hire_date"
            placeholder="hire_date"
            class="input input-bordered w-full"
            required
        >

        <input
            type="text"
            name="manager_id"
            placeholder="Manager ID"
            class="input input-bordered w-full"
        >

        <select
            name="employment_status"
            class="select select-bordered w-full"
            required
        >
            <option value="">Employment Status</option>
            <option>Active</option>
            <option>Inactive</option>
            <option>Resigned</option>
        </select>

        <textarea
            name="address"
            placeholder="Address"
            class="textarea textarea-bordered col-span-2"
            rows="3"
            required
        ></textarea>

        <button
            type="submit"
            name="submit"
            class="btn btn-info col-span-2 text-white"
        >
            Add Employee
        </button>

        <a
            href="index.php"
            class="btn btn-outline col-span-2"
        >
            Back
        </a>

    </form>

</div>

</body>
</html>