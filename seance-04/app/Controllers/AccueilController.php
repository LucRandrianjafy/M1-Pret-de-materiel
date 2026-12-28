<?php
namespace App\Controller;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->vue('accueil', [], NOM_APPLICATION);
    }
}