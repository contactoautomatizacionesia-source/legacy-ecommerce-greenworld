<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SelectionController extends Controller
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
    * Show the application shop grid.
    *
    * @return \Illuminate\Contracts\Support\Renderable
    */
   public function index(Request $request)
   {
      $data = $this->controller->base;

      $url = urldecode($request->url);
      $selection = json_decode(Http::get("{$data['api']}get_selection/{$url}"));
      $data["selection"] = $selection;
      $data["products"] = json_decode(Http::get("{$data['api']}get_selection_products/{$selection->id}"));

      $home = config('config_page.app_name', 'Verdeyvida');
      $bread_crumbs = [
         ["name" => "{$home}", "href" => "/"],
         ["name" => "{$selection->title}", "href" => null]
      ];

      $data["breadcrumbs"] = $bread_crumbs;
      $data["title"] = "{$selection->title}";

      return view('selections.index', $data);
   }

}
