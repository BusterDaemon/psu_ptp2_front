<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Busterd\GoidaFront\Html\Topper;
use Busterd\GoidaFront\Models\Product;
use Busterd\GoidaFront\RngStrings\GetRandomText;

$idPrd = $_GET["idProd"];
$topper = new Topper();
$rngText = new GetRandomText();


$url = "http://127.0.0.1:1111/api/get_id?id=" . $idPrd;
$curl = curl_init("");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);
$response = curl_exec($curl);

$product = Product::fromJsonString($response);

?>

<!DOCTYPE html>

<head>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/details.js"></script>
</head>

<div id="root">
    <?php $topper->RenderTopper() ?>
    <div id="title">
        <h1>Информация о товаре</h1>
    </div>
    <div id="details">
        <img src="<?php
        if ($product->get_image() == "") {
            echo "img/no_img.png";
        } else {
            echo $product->get_image();
        }
        ?>">
        <div class="prdDetails">
            <h2><?php echo $product->get_name() ?></h2>
            <span>Описание:</span>
            <span><?php echo $product->get_definition() ?></span>
            <span>Стоимость: <?php echo $product->get_price() ?> рублей</span>
            <div class="detSubmitBtns">
                <form action="/edit.php">
                    <input type="hidden" id="prdID" value="<?php echo $product->get_id() ?>" name="prdId">
                    <input type="submit" value="Редактировать" class="dtBtn">
                </form>
                <button class="dtBtn" onclick="submitDelete()"><?php echo $rngText->GetRandomDeleteText() ?></button>
            </div>
        </div>
    </div>
</div>