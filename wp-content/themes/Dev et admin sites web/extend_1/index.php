<?php
// index.php — Starter (Mini Snack Shop)
// Goals: variables, PHP-in-HTML, arrays, foreach loops, simple math
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Mini Snack Shop</title>
    <style>
        body {
            font-family: system-ui, Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            margin-bottom: 6px;
        }

        small {
            color: #666;
        }

        table {
            border-collapse: collapse;
            width: 520px;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }

        tfoot td {
            font-weight: bold;
        }

        .right {
            text-align: right;
        }

        .note {
            background: #f6f8fa;
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            width: 520px;
        }
    </style>
</head>

<body>

    <?php
    // 1) Variables
    $shopName = "Mini Snack Shop";
    $taxRate = 0.21; // 21 percent VAT

    // 2) Array of products (name and price) — add at least 5 items
    $products = [
        ["name" => "Chocolate Chip Cookie", "price" => 1.80],
        ["name" => "Banana Bread Slice",    "price" => 2.90],
        ["name" => "Iced Coffee",           "price" => 3.50],
        ["name" => "Granola Bar",           "price" => 2.20],
        ["name" => "Sparkling Water",       "price" => 1.50],
    ];

    // 3) Calculate subtotal using a loop
    $subtotal = 0;

    // TODO: loop over $products and add each price to $subtotal
    ?>

    <h1><?php echo $shopName; ?></h1>
    <small>PHP warm-up: variables, arrays, loops</small>

    <div class="note">
        <strong>Instructions</strong>
        <ol>
            <li>Complete the loop that computes <code>$subtotal</code>.</li>
            <li>Print the product rows inside the table using a loop.</li>
            <li>Compute <code>$tax</code> and <code>$total</code> and print them in the footer.</li>
            <li>Format prices with two decimals like <code>1.80</code> using <code>number_format</code>.</li>
        </ol>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Item</th>
                <th class="right">Price (€)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 4) Print each product as a table row with its index (starting at 1)
            // Example row shape:
            // <tr><td>1</td><td>Chocolate Chip Cookie</td><td class="right">1.80</td></tr>

            // TODO: write a foreach that echoes rows for all products
            ?>
        </tbody>
        <tfoot>
            <?php
            // 5) Compute tax and total
            // TODO: $tax = ...   $total = ...
            // Helpful: number_format($value, 2)
            ?>
            <tr>
                <td colspan="2" class="right">Subtotal</td>
                <td class="right">
                    <?php /* TODO: echo formatted $subtotal */ ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="right">Tax (<?php echo (int)($taxRate * 100); ?>%)</td>
                <td class="right">
                    <?php /* TODO: echo formatted $tax */ ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="right">Total</td>
                <td class="right">
                    <?php /* TODO: echo formatted $total */ ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <p><em>Tip:</em> Use <code>number_format($value, 2)</code> to print two decimals.</p>

</body>

</html>