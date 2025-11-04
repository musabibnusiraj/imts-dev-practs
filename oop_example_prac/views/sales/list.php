<?php
require_once '../../models/Sale.php';
require_once '../../models/Customer.php';
$saleObj = new Sale();
$sales = $saleObj->getAll();
?>

<a href="../../index.php">Home</a> |
<a href="form_new_sale.php">Add new sale</a><br><br>

<table border="1">
    <tr>
        <th>Sales Date</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Action</th>
    </tr>
    <?php
    foreach ($sales as $sale) {

    ?>
        <tr>
            <td><?php echo $sale['sales_date']; ?></td>
            <td><?php echo $sale['c_name']; ?></td>
            <td><?php echo $sale['total']; ?></td>
            <td>
                <a href="form_edit_sale.php?sale_id=<?php echo $sale['id']; ?>">Edit</a> |
                <a href="delete.php?sale_id=<?php echo $sale['id']; ?>">Delete</a>
                <a href="./../sale-items/list.php?sale_id=<?php echo $sale['id']; ?>">Details</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>