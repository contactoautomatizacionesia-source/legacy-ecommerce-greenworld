<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShippingPromotionController extends Controller
{
   public $controller = null;

   /**
      * Create a new controller instance.
      *
      * @return void
      */
   public function __construct(Request $request)
   {
      $this->controller = new Controller($request);
      $this->controller->index($request);
   }

   /**
    * Show the application index.
    *
    * @return \Illuminate\Contracts\Support\Renderable
    */
   public function index(Request $request)
   {
      $data = $this->controller->base;

      $shipping_promotion = json_decode(Http::post("{$data['api']}get_shipping_promotion", ["promotion" => urldecode($request->promotion)]));
      $data["shipping_promotion"] = $shipping_promotion;

      foreach($shipping_promotion as $promotion) {
         $selections = json_decode(Http::post("{$data['api']}get_selections", ["selections" => $promotion->selections]));
         $data["selections"] = $selections;
         $coupones = json_decode(Http::post("{$data['api']}get_coupones", ["coupones" => $promotion->promotion_code]));
         $data["coupones"] = $coupones;
         $articles_blog = json_decode(Http::post("{$data['api']}get_articles_blog", ["articles_blog" => $promotion->articles_blog]));
         $data["articles_blog"] = $articles_blog;
      }

      $breadcrumbs = json_encode([
         ["name" => "home", "href" => "/"],
         ["name" => "Selecciones {$shipping_promotion[0]->subject}", "href" => $selections[0]->url]
      ]);
      $data["breadcrumbs"] = json_decode($breadcrumbs);
      $data["title"] = "Promotion";

      return view('promotion.index', $data);
   }

}