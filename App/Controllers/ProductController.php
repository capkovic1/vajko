<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Review;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class ProductController
 * Handles CRUD operations for products.
 *
 * @package App\Controllers
 */
class ProductController extends BaseController
{
    /**
     * Displays all products (Read).
     */
    public function index(Request $request): Response
    {
        return $this->html(['produkty' => Product::getAll()]);
    }
    public function eshopAdmin(Request $request): Response
    {
        // Načítame produkty z databázy a pošleme ich do šablóny (eshopAdmin.view.php)
        return $this->html([
            'produkty' => Product::getAll()
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->html([
            'produkt' => new Product()
        ]);
    }

    /**
     * Displays the form for editing an existing product (Update form).
     *
     * @throws HttpException If the product does not exist.
     */
    public function edit(Request $request): Response
    {
        return $this->html(['produkt' => $this->findProduct($request)]);
    }

    /**
     * Saves a new or an edited product and redirects to the list.
     *
     * @throws HttpException If the edited product does not exist.
     */
    public function save(Request $request): Response
    {
        // Ak je ID v requeste väčšie ako 0, upravujeme existujúci produkt, inak vytvárat nový
        $produkt = (int)$request->value('id') > 0 ? $this->findProduct($request) : new Product();

        // Framework automaticky naplní dáta z formulára podľa $fillable v modeli!
        $produkt->setFromRequest($request);

        $produkt->save();

        return $this->redirect($this->url('product.eshopAdmin')); // Uprav podla názvu route v tvojom projekte
    }

    /**
     * Deletes a product and redirects to the list.
     *
     * @throws HttpException If the product does not exist or the request is not POST.
     */
    public function delete(Request $request): Response
    {
        $this->findProduct($request)->delete();

        return $this->redirect($this->url('product.eshopAdmin'));
    }

    /**
     * Loads the product identified by the `id` request parameter.
     *
     * @throws HttpException If the product does not exist.
     */
    private function findProduct(Request $request): Product
    {
        $produkt = Product::getOne((int)$request->value('id'));
        if ($produkt === null) {
            throw new HttpException(404, 'Produkt neexistuje.');
        }
        return $produkt;
    }
    /**
     * Displays a single product detail.
     *
     * @throws HttpException If the product does not exist.
     */
    public function detail(Request $request): Response
    {
        $produkt = $this->findProduct($request);

        // Môžeme sem neskôr natiahnuť aj recenzie pre tento produkt, ak chceš
        return $this->html([
            'produkt' => $produkt
        ]);
    }

    public function addReview(Request $request): Response
    {
        $produkt = $this->findProduct($request);

        // Vytvoríme novú recenziu a naplníme ju dátami z requestu
        $recenzia = new Review();
        $recenzia->setProduktId($produkt->getId());
        $recenzia->setAutor($request->value('autor'));
        $recenzia->setHodnotenie((int)$request->value('hodnotenie'));
        $recenzia->setKomentar($request->value('komentar'));
        $recenzia->setDatum(date('Y-m-d H:i:s'));
        $recenzia->save();

        // Presmerujeme späť na detail produktu
        return $this->redirect($this->url('product.detail', ['id' => $produkt->getId()]));
    }
    public function deleteReview(Request $request): Response
    {
        $recenziaId = (int)$request->value('review_id');
        $recenzia = Review::getOne($recenziaId);

        if ($recenzia === null) {
            throw new HttpException(404, 'Recenzia neexistuje.');
        }

        $produktId = $recenzia->getProduktId();
        $recenzia->delete();

        return $this->redirect($this->url('product.detail', ['id' => $produktId]));
    }
    public function editReview(Request $request): Response
    {
        $recenziaId = (int)$request->value('review_id');
        $recenzia = Review::getOne($recenziaId);

        if ($recenzia === null) {
            throw new HttpException(404, 'Recenzia neexistuje.');
        }

        // Aktualizujeme recenziu s novými hodnotami z requestu
        $recenzia->setAutor($request->value('autor'));
        $recenzia->setHodnotenie((int)$request->value('hodnotenie'));
        $recenzia->setKomentar($request->value('komentar'));
        $recenzia->save();

        return $this->redirect($this->url('product.detail', ['id' => $recenzia->getProduktId()]));
    }

}