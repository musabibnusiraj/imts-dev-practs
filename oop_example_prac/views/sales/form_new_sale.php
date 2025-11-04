<?php
require_once '../../models/Customer.php';
$cusObj = new Customer();
$customers = $cusObj->getAll();
?>

<form action="save_sale.php" method="post">
    <span>Name: </span>
    <input type="date" name="sales_date" /><br><br>
    <span>Customer: </span>
    <select name="customer_id">
        <option></option>
        <?php
        foreach ($customers as $c) {
        ?>
            <option value="<?php echo $c['id'] ?> "><?php echo $c['name'] ?> </option>
        <?php
        }
        ?>
    </select>
    <br><br>
    <button>Save</button>
</form>