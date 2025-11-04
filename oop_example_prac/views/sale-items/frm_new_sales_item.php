<?php
require_once '../../models/Item.php';
$i = new Item();
$items = $i->getAll();
?>

<form action="save_sales_item.php" method="post">
    <input type="hidden" name="sale_id" value="<?php echo $_GET['sale_id']; ?>" />
    <span>Item: </span>
    <select name="item_id">
        <option></option>
        <?php
        foreach ($items as $i) {
        ?>
            <option value="<?php echo $i['id'] ?>"><?php echo $i['name'] . " - " . $i['price'] . " LKR"; ?></option>
        <?php
        }
        ?>
    </select><br /><br />
    <span>Qty: </span>
    <input type="number" name="qty"><br /><br />
    <button>Save</button>
</form>

<a href="list.php?sale_id=<?php echo $_GET['sale_id']; ?>">Done</a>