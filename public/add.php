<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Busterd\GoidaFront\Html\Topper;
use Busterd\GoidaFront\RngStrings\GetRandomText;

$rngText = new GetRandomText();
$topper = new Topper();

?>


<!DOCTYPE html>

<head>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/add.js"></script>
</head>


<div id="root">
    <?php $topper->RenderTopper() ?>
    <div id="title">
        <h1><?php echo $rngText->GetRandomAddText() ?></h1>
    </div>
    <div id="addDetails">
        <div class="addDetail">
            <span>Название:</span>
            <input type="text" id="name">
        </div>
        <div class="addDetail">
            <span>Описание:</span>
            <textarea id="definition"></textarea>
        </div>
        <div class="addDetail">
            <span>Стоимость:</span>
            <input type="number" id="price" step="0.1">
        </div>
        <div class="addDetail">
            <span>Изображение:</span>
            <input type="file" id="img" accept=".jpg,.png,.webp,.jpeg">
        </div>
        <div class="dtBtn" onclick="submitDetails()">Отправить сведения</div>
    </div>

</div>