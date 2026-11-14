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

        $workshopy = Workshop::getAll();

        return $this->html([
            'workshopy' => $workshopy
        ]);
    }




    public function info(Request $request): Response
    {
        return $this->html([
            $request
        ]);
    }
}