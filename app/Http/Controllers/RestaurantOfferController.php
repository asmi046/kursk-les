<?php

namespace App\Http\Controllers;

use App\Models\ContentBlock;

class RestaurantOfferController extends Controller
{
    public function index()
    {
        $offers = ContentBlock::group('restaurant_offer');

        return view('restaurant-offer', [
            'title' => 'Эксклюзивное предложение для кафе и ресторанов',
            'offers' => $offers,
        ]);
    }
}
