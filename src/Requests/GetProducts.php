<?php

namespace Busterd\GoidaFront\Requests;

use Busterd\GoidaFront\Models\Product;

class GetProducts
{
    private array $products = [];
    public function requestProductList(string $url)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($curl);

        $this->products = Product::listFromJsonString($response);
    }

    public function getAllProducts(): array
    {
        return $this->products;
    }
}