<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Workshop;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 */
class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    public function index(Request $request): Response
    {
        return $this->home($request);
    }

    public function home(Request $request): Response
    {
        // (Voliteľné) Ak je tabuľka workshopov prázdna, môžeme do nej vložiť počiatočné dáta
        if (empty(Workshop::getAll())) {
            $pociatocneWorkshopy = [
                ['nazov' => 'Workshop Bratislava', 'cena' => 39.99, 'adresa' => 'Trnavecká cesta 4, Bratislava'],
                ['nazov' => 'Workshop Košice', 'cena' => 39.99, 'adresa' => 'Hlavná 12, Košice'],
                ['nazov' => 'Workshop Nitra', 'cena' => 39.99, 'adresa' => 'Štefánikova tr. 25, Nitra'],
                ['nazov' => 'Tricking Camp 2024', 'cena' => 149.99, 'adresa' => 'Športová hala, Banská Bystrica'],
            ];

            foreach ($pociatocneWorkshopy as $data) {
                $workshop = new Workshop();
                $workshop->setNazov($data['nazov']);
                $workshop->setCena($data['cena']);
                $workshop->setAdresa($data['adresa']);
                $workshop->save();
            }
        }

        // Načítame workshopy reálne z databázy
        $workshopy = Workshop::getAll();

        return $this->html([
            'workshopy' => $workshopy
        ]);
    }

    public function eshop(Request $request): Response
    {
        // Načítame produkty z databázy a pošleme ich do šablóny (eshop.view.php)
        return $this->html([
            'produkty' => Product::getAll()
        ]);
    }

    public function eshopAdmin(Request $request): Response
    {
        // Načítame produkty z databázy a pošleme ich do šablóny (eshopAdmin.view.php)
        return $this->html([
            'produkty' => Product::getAll()
        ]);
    }

    public function info(Request $request): Response
    {
        return $this->html([
            $request
        ]);
    }
}