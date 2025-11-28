<!DOCTYPE html>
<html>

<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">
        <h2>Order Summary</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item => $qty): ?>
                    <?php 
                    $price=0;
if($item =='Pen'){
    $price = 10;
}
elseif($item == 'Book'){
    $price = 50;
}
elseif($item == 'Pencil'){
    $price = 5;
}
else{
    $price = 3;
}
                    ?>
                    
                    <tr>
                        <td><?= $item  ?></td>
                        <td><?= $price ?> </td>
                        <td><?= $qty ?> </td>
                        <td><?= $qty * $price ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Total Amount: ₹<?= $total ?></h3>

    </div>

</body>

</html>