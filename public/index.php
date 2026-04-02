<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Busterd\GoidaFront\Html\Topper;
use Busterd\GoidaFront\Requests\GetProducts;

$topper = new Topper();
$prdGetter = new GetProducts();
$prdGetter->requestProductList("http://127.0.0.1:1111/api/get_all");

?>

<!DOCTYPE html>

<head>
    <link rel="stylesheet" href="css/style.css">
</head>


<div id="root">
    <?php $topper->RenderTopper() ?>
    <div id="title">
        <h1>Наши товары и услуги</h1>
    </div>
    <div id="products">
        <?php
        foreach ($prdGetter->getAllProducts() as $v) {
            $v->render_html();
        }
        ?>
    </div>
</div>