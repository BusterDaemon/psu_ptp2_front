<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Busterd\GoidaFront\Html\Topper;
use Busterd\GoidaFront\Models\Product;

$prdID = $_GET["prdId"];

$topper = new Topper();

$url = "http://127.0.0.1:1111/api/get_id?id=" . $prdID;
$curl = curl_init("");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);
$response = curl_exec($curl);

$prd = Product::fromJsonString($response);

?>


<!DOCTYPE html>

<head>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/update.js"></script>
</head>

<div id="root">
    <?php $topper->RenderTopper() ?>
    <div id="title">
        <h1>Внесите корректировки</h1>
    </div>

    <div id="addDetails">
        <div class="addDetail">
            <span>Название:</span>
            <input type="text" id="name" value="<?php echo $prd->get_name() ?>">
            <input type="hidden" id="id" value="<?php echo $prdID ?>">
        </div>
        <div class="addDetail">
            <span>Описание:</span>
            <textarea id="definition"><?php echo $prd->get_definition() ?></textarea>
        </div>
        <div class="addDetail">
            <span>Стоимость:</span>
            <input type="number" id="price" step="0.1" value="<?php echo $prd->get_price() ?>">
        </div>
        <div class="addDetail">
            <span>Изображение:</span>
            <input type="file" id="img" accept=".jpg,.png,.webp,.jpeg">
        </div>
        <div class="dtBtn" onclick="submitUpdate()">Отправить сведения</div>
    </div>

</div>