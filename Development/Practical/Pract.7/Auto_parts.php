<?php
/* Пояснение:
imageUrl - строка с относительным адресом изображения на сайте
stock - лог значение - наличие товара на складе
'offer' - строка с акцией на товар (если нет акции - пустая строка) */
echo "Задание 1 <br> ";
echo "Создайте массив товаров для интернет магазина канцтоваров (10 товаров в 4 категориях).

Массив состоит из массивов с данными товаров. В каждом массиве данных товара находятся элементы с такими ключами:

'name','category', 'price', 'brand', 'imageUrl','stock','offer'";
$products = [
    ['name' => 'Фильтр масляный', 'category' => 'Двигатель', 'price' => 450, 'brand' => 'MANN', 'imageUrl' => 'img/filter1.jpg', 'stock' => true, 'offer' => 'Скидка 10%'],
    ['name' => 'Свеча зажигания', 'category' => 'Двигатель', 'price' => 320, 'brand' => 'NGK', 'imageUrl' => 'img/spark1.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Ремень ГРМ', 'category' => 'Двигатель', 'price' => 1800, 'brand' => 'Gates', 'imageUrl' => 'img/belt1.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Амортизатор', 'category' => 'Подвеска', 'price' => 3500, 'brand' => 'KYB', 'imageUrl' => 'img/shock1.jpg', 'stock' => true, 'offer' => 'Скидка 15%'],
    ['name' => 'Шаровая опора', 'category' => 'Подвеска', 'price' => 1200, 'brand' => 'Lemforder', 'imageUrl' => 'img/ball1.jpg', 'stock' => false, 'offer' => ''],
    ['name' => 'Колодки тормозные', 'category' => 'Тормозная система', 'price' => 2200, 'brand' => 'Brembo', 'imageUrl' => 'img/pads1.jpg', 'stock' => true, 'offer' => '3 по цене 2'],
    ['name' => 'Диск тормозной', 'category' => 'Тормозная система', 'price' => 4000, 'brand' => 'ATE', 'imageUrl' => 'img/disc1.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Аккумулятор 60А', 'category' => 'Электрика', 'price' => 6500, 'brand' => 'Varta', 'imageUrl' => 'img/battery1.jpg', 'stock' => true, 'offer' => 'Скидка 5%'],
    ['name' => 'Лампа H7', 'category' => 'Электрика', 'price' => 250, 'brand' => 'Osram', 'imageUrl' => 'img/lamp1.jpg', 'stock' => false, 'offer' => ''],
    ['name' => 'Щетки стеклоочистителя', 'category' => 'Электрика', 'price' => 700, 'brand' => 'Bosch', 'imageUrl' => 'img/wipers1.jpg', 'stock' => true, 'offer' => 'Скидка 20%']
];echo "<br><br><hr> Задание 2 <br>";
// Формируем строки через array_map (без foreach)
$lines = array_map(function($p) {
    return "{$p['name']} - {$p['category']} - {$p['brand']} {$p['price']}р";
}, $products);

// Выводим все строки через implode
echo implode("<br>", $lines);

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Название</th><th>Категория</th><th>Бренд</th><th>Цена</th></tr>";

echo "<br><br> <hr> Задание 3 ";
foreach ($products as $p) {
    echo "<tr>
            <td>{$p['name']}</td>
            <td>{$p['category']}</td>
            <td>{$p['brand']}</td>
            <td>{$p['price']}р</td>
          </tr>";
}

echo "</table>";
echo "<br><br><hr> Задание 4 ";
/* array_column - Берёт многомерный массив $products (например, список товаров из базы данных) и «вытаскивает» значения только из колонки 'category', собирая их в один простой список. */
/* array_unique(...) - Удаляет все повторяющиеся значения из полученного списка, оставляя только уникальные названия. */
$category = trim($_POST['category'] ?? '');
$realCategories = array_unique(array_column($products, 'category'));
$realCategories[] = 'Тюнинг';
?>
<form method="post">
    <label>Введите категорию:</label>
    <input type="text" name="category" value="<?= htmlspecialchars($category) ?>" placeholder="Например: Двигатель" ><!--  placeholder, который выводит текст-подсказку внутри пустого поля ввода -->
    <button type="submit">Показать</button>
</form>

<?php
if ($category !== '') {
    if (!in_array($category, $realCategories)) {
        echo "Ничего не найдено";
    } else {
        $found = array_filter($products, function($p) use ($category) {
            return $p['category'] == $category;
        });
        if (count($found) == 0) {
            echo "В категории пока нет товаров";
        } else {
            foreach ($found as $p) {
                echo "{$p['name']} - {$p['category']} - {$p['brand']} {$p['price']}р<br>";
            }
        }
    }
}?>
<?php echo "<hr><h2>Задание 5 — Карточка товара</h2>"; ?>

<?php
// Если массив $products ещё не определён выше — берём его из Задания 1
// (у вас он уже есть, но на всякий случай не трогаем)

$searchName = trim($_POST['product_name'] ?? '');
?>

<form method="post">
    <label>Введите наименование товара:</label>
    <input type="text" name="product_name" value="<?= htmlspecialchars($searchName) ?>" placeholder="Например: Амортизатор">
    <button type="submit">Найти</button>
</form>

<?php
if ($searchName !== '') {

    // Ищем товары с таким наименованием
    $found = array_values(array_filter($products, function($p) use ($searchName) {
        return $p['name'] == $searchName;
    }));

    if (count($found) == 0) {
        echo "<p>Ничего не найдено</p>";
    } else {
        // Берём первый найденный
        $p = $found[0];
        ?>
        <div class="card">
            <h3><?= $p['name'] ?></h3>
            <img src="<?= $p['imageUrl'] ?? '' ?>" alt="<?= $p['name'] ?>">

            <?php if (($p['offer'] ?? '') != ''): ?>
                <p class="offer">Акция: <?= $p['offer'] ?></p>
            <?php endif; ?>

            <?php if (!($p['stock'] ?? true)): ?>
                <p class="nostock">Нет на складе</p>
            <?php endif; ?>

            <p class="price"><strong>Цена: <?= $p['price'] ?> руб.</strong></p>
        </div>
        <?php
    }
}
?>
<?php echo "<hr>Задание 6"; ?>

<?php
usort($products, function($a, $b) {
    return $a['price'] <=> $b['price'];
});
?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Название</th>
        <th>Категория</th>
        <th>Бренд</th>
        <th>Цена</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['name'] ?></td>
        <td><?= $p['category'] ?></td>
        <td><?= $p['brand'] ?></td>
        <td><?= $p['price'] ?>р</td>
    </tr>
    <?php endforeach; ?>
</table>
<?php echo "<hr>Задание 7"; ?>

<?php
// Получаем список уникальных категорий
$categories = array_unique(array_column($products, 'category'));

// Для каждой категории выводим её товары
foreach ($categories as $cat) {
    echo "<h3>{$cat}</h3>";

    // Фильтруем товары этой категории
    $items = array_filter($products, function($p) use ($cat) {
        return $p['category'] == $cat;
    });

    foreach ($items as $p) {
        echo "<p>{$p['name']} - {$p['brand']} {$p['price']} р.</p>";
    }
}
?><?php echo "<hr>Задание 8 <br>"; ?>

<?php
// Сортируем по категории (по алфавиту)
usort($products, function($a, $b) {
    return $a['category'] <=> $b['category'];
});
?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Название</th>
        <th>Категория</th>
        <th>Бренд</th>
        <th>Цена</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['name'] ?></td>
        <td><?= $p['category'] ?></td>
        <td><?= $p['brand'] ?></td>
        <td><?= $p['price'] ?>р</td>
    </tr>
    <?php endforeach; ?>
</table>