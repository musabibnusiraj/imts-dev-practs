<?php
require_once '../../models/Customer.php';
$customerObj = new Customer();
$customers = $customerObj->getAll();
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }

        .nav-links {
            margin-bottom: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #007bff;
            padding: 8px 15px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }

        .nav-links a:hover {
            background-color: #007bff;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .action-links a {
            color: #007bff;
            text-decoration: none;
            margin-right: 10px;
        }

        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="nav-links">
        <a href="../../index.php">Home</a>
        <a href="form_new_customer.php">Add new customer</a>
    </div>

    <table>
        <tr>
            <th>Name</th>
            <th>Mobile</th>
            <th>Action</th>
        </tr>
        <?php foreach ($customers as $customer) { ?>
            <tr>
                <td><?php echo ($customer['name']); ?></td>
                <td><?php echo ($customer['mobile']); ?></td>
                <td class="action-links">
                    <a href="form_edit_customer.php?cust_id=<?php echo $customer['id']; ?>">Edit</a> |
                    <a href="delete.php?cust_id=<?php echo $customer['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>