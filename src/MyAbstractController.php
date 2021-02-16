<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\MyTools;

class MyAbstractController extends AbstractController
{
    private $tools;

    public function __construct()
    {
        $this->tools = new MyTools();
    }
}