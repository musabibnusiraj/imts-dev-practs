<?php
require_once '../../models/Item.php';
$c = new Item();
$item = $c->getById($_GET['item_id']);

?>
<form action="save_item.php" method="post">
    <input type="hidden" name="id" value="<?php echo $item['id']; ?>" /><br><br>
    <input type="text" name="name" value="<?php echo $item['name']; ?>" /><br><br>
    <input type="text" name="price" value="<?php echo $item['price']; ?>" /><br><br>
    <button>Save</button>
</form>