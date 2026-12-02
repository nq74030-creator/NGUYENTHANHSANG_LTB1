<?php

function formatPrice($price, $currency = "đ")
{
    return number_format($price, 0, ",", ".") . " $currency";
}

function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'];
    }
    return $total;
}

function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }
    return $total;
}

/**
 * Lọc danh sách sản phẩm theo mã SP (id) hoặc tên SP (proname)
 */
function filterProducts($products, $keyword)
{
    $keyword = trim($keyword);
    if ($keyword === '') {
        return $products;
    }

    $result = [];
    foreach ($products as $product) {
        if (
            stripos($product['id'], $keyword) !== false ||
            stripos($product['proname'], $keyword) !== false
        ) {
            $result[] = $product;
        }
    }

    return $result;
}

function showProductTable($products, $tableTitle)
{
    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120' class='text-center'>Số lượng</th>
                <th width='180' class='text-end'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";

    if (empty($products)) {
        echo "<tr><td colspan='5' class='text-center text-muted'>Không tìm thấy sản phẩm phù hợp.</td></tr>";
    } else {
        foreach ($products as $key => $product) {
            echo "<tr>";
            echo "<td>" . ($key + 1) . "</td>";
            echo "<td>" . htmlspecialchars($product['id']) . "</td>";
            echo "<td>" . htmlspecialchars($product['proname']) . "</td>";
            echo "<td class='text-center'>" . (int)$product['quantity'] . "</td>";
            echo "<td class='text-end'>" . formatPrice($product['price']) . "</td>";
            echo "</tr>";
        }
    }

    $totalQuantity = getTotalQuantity($products);
    $totalPrice = formatPrice(getTotalPrice($products));

    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>{$totalQuantity}</td>
                <td class='text-end'>{$totalPrice}</td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}