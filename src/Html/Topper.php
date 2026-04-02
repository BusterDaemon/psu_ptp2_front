<?php

namespace Busterd\GoidaFront\Html;

use Busterd\GoidaFront\RngStrings\GetRandomText;

class Topper
{
    public function RenderTopper()
    {
        $rngText = new GetRandomText();
        echo '<div id="topper">';
        echo '<a href="/"><span>' . $rngText->GetRandomHomeText() . '</span></a>';
        echo '<a href="/add.php"><span>' . $rngText->GetRandomAddText() . '</span></a>';
        echo '</div>';
    }
}
