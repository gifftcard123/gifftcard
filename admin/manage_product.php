<?php require('Common/Header.php') ?>
<?php
    $cat_id = $_GET['category'];

?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Product Order</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f8f8; }
    .product-list { list-style: none; padding: 0; width: 320px; margin: 50px auto; }
    .product-item {
      background: #fff;
      margin: 8px 0;
      padding: 12px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      cursor: move;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .save-msg {
      text-align: center;
      color: green;
      font-weight: bold;
      display: none;
    }
  </style>
</head>
<body>

<h2 style="text-align:center;">🧩 Drag and Drop to Reorder Products</h2>
<ul id="sortable" class="product-list">
    <?php
                            $get_data = fetch_data('brands', '*', "Category LIKE '%$cat_id%'", "ORDER BY sort_order ASC");
                            $get_r = $get_data['row'];
                            $get_f = $get_data['data'];

                            for ($i = 0; $i < count($get_f); $i++) {
                                $BrandName = $get_f[$i]['BrandName'];
                                $id = $get_f[$i]['id'];
                                $category = $get_f[$i]['Category'];
    echo"<li class='product-item' data-id='$id'>
       $BrandName
    </li>";
  }
                            ?>
</ul>
<p class="save-msg" id="saveMsg">✅ Order updated successfully!</p>

<script>
  const el = document.getElementById('sortable');
  new Sortable(el, {
    animation: 150,
    onEnd: function () {
      let order = [];
      $('#sortable .product-item').each(function(){
        order.push($(this).data('id'));
      });

      $.ajax({
        url: 'update_order.php',
        method: 'POST',
        data: { order: order },
        success: function(){
          $('#saveMsg').fadeIn().delay(1000).fadeOut();
        }
      });
    }
  });
</script>

</body>
</html>


<?php require('Common/Footer.php') ?>

