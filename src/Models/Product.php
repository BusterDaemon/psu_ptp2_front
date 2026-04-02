<?php
namespace Busterd\GoidaFront\Models;

use Square\Pjson\Json;
use Square\Pjson\JsonSerialize;

class Product
{
    use JsonSerialize;

    #[Json]
    private string $id;
    #[Json]
    private string $name;
    #[Json]
    private string $definition;
    #[Json]
    private float $price;
    #[Json]
    private string $image;

    public function __construct(string $id, string $name, string $definition, float $price, string $image)
    {
        $this->id = $id;
        $this->name = $name;
        $this->definition = $definition;
        $this->price = $price;
        $this->image = $image;
    }

    public function get_id(): string
    {
        return $this->id;
    }

    public function get_name(): string
    {
        return $this->name;
    }

    public function get_definition(): string
    {
        return $this->definition;
    }

    public function get_price(): float
    {
        return $this->price;
    }

    public function get_image(): string
    {
        return $this->image;
    }

    public function render_html()
    {
        echo '<div class="product">';

        if ($this->get_image() == "") {
            echo '<img src="./img/no_img.png">';
        } else {
            echo '<img src="' . $this->get_image() . '">';
        }
        echo '<span>' . $this->get_name() . '</span>';
        echo '<span>Цена: ' . $this->get_price() . ' руб.</span>';

        echo '<form action="/details.php">';
        echo '<input type="submit" value="Узнать детали" class="dtBtn">';
        echo '<input type="hidden" value="' . $this->get_id() . '" name="idProd">';
        echo '</form>';

        echo '</div>';
    }
}