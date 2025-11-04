<?php
require_once '../../models/Customer.php';
$c = new Customer();
$customer = $c->getById($_GET['cust_id']);
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }

        form {
            background: #f4f4f4;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <form action="save_customer.php" method="post">
        <input type="hidden" name="id" value="<?php echo $customer['id']; ?>" />
        <input type="text" name="name" value="<?php echo $customer['name']; ?>" placeholder="Name" />
        <input type="text" name="mobile" value="<?php echo $customer['mobile']; ?>" placeholder="Mobile" />
        <button>Save</button>
    </form>
</body>

</html>