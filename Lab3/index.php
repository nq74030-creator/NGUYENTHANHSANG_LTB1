<?php
require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000, "image" => "dell.jpg"],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000, "image" => "hp.jpg"],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14800000, "image" => "asus.jpg"],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad Slim 5", "quantity" => 7, "price" => 18500000, "image" => "lenovo.jpg"],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 13900000, "image" => "acer.jpg"],
    ["id" => "LT006", "proname" => "MacBook Air M2", "quantity" => 6, "price" => 24500000, "image" => "macbook.jpg"],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 11, "price" => 15200000, "image" => "msi.jpg"],
    ["id" => "LT008", "proname" => "Dell Vostro 3520", "quantity" => 8, "price" => 15900000, "image" => "vostro.jpg"],
    ["id" => "LT009", "proname" => "HP Envy x360", "quantity" => 5, "price" => 22800000, "image" => "envy.jpg"],
    ["id" => "LT010", "proname" => "Lenovo ThinkPad E14", "quantity" => 10, "price" => 21400000, "image" => "thinkpad.jpg"],
];

// Danh sách Phụ kiện
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000, "image" => "m331.jpg"],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000, "image" => "ek87.jpg"],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud Stinger", "quantity" => 15, "price" => 1150000, "image" => "hyperx.jpg"],
    ["id" => "PK004", "proname" => "Lót chuột cỡ lớn 80x30", "quantity" => 40, "price" => 120000, "image" => "lotchuot.jpg"],
    ["id" => "PK005", "proname" => "Hub chuyển đổi Type-C 6 trong 1", "quantity" => 18, "price" => 550000, "image" => "hub.jpg"],
    ["id" => "PK006", "proname" => "USB Kingston 64GB", "quantity" => 25, "price" => 190000, "image" => "usb.jpg"],
    ["id" => "PK007", "proname" => "Ổ cứng di động SSD 500GB", "quantity" => 12, "price" => 1650000, "image" => "ssd.jpg"],
    ["id" => "PK008", "proname" => "Giá đỡ laptop nhôm", "quantity" => 22, "price" => 280000, "image" => "giado.jpg"],
    ["id" => "PK009", "proname" => "Webcam Full HD 1080p", "quantity" => 14, "price" => 790000, "image" => "webcam.jpg"],
    ["id" => "PK010", "proname" => "Balo chống sốc 15.6 inch", "quantity" => 16, "price" => 450000, "image" => "balo.jpg"],
];

require_once __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Loại C2"); ?>
    </section>

    <section class="mb-5">
        <h2>Lorem ipsum dolor sit amet.</h2>
        <p class="text-muted">
            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid ex consequuntur quidem tenetur error ad similique, molestias non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatibus facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorum explicabo. Harum in minima possimus!.
        </p>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>