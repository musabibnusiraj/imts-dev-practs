<?php
require_once '../../models/Item.php';
$itemObj = new Item();
$items = $itemObj->getAll();
?>

<a href="../../index.php">Home</a> |
<a href="form_new_item.php">Add new item</a><br><br>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Action</th>
    </tr>
    <?php
    foreach ($items as $item) {
    ?>
        <tr>
            <td><?php echo $item['name']; ?></td>
            <td><?php echo $item['price']; ?></td>
            <td>
                <a href="form_edit_item.php?item_id=<?php echo $item['id']; ?>">Edit</a> |
                <a href="delete.php?item_id=<?php echo $item['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>