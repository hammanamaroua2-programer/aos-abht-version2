<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Article extends Component
{
    public $image;
    public $titre;
    public $texte;
    public $url;

    public function __construct($image, $titre, $texte, $url)
    {
        $this->image = $image;
        $this->titre = $titre;
        $this->texte = $texte;
        $this->url = $url;
    }

    public function render()
    {
        return view('components.article');
    }
}
