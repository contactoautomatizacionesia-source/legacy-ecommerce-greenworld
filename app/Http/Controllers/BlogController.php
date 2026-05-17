<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;


class BlogController extends Controller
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
    * Destruct class
    */
   public function __destruct()
   {
      $this->controller = null;
   }

   /**
    * Show the application index.
    *
    * @return \Illuminate\Contracts\Support\Renderable
    */
    public function index(Request $request)
    {
        // Procesar los parámetros de entrada
        $category = isset($request->category) ? ($request->category == "*" ? " " : urldecode($request->category)) : " ";
        $criteria = $request->criteria ?? " ";
        $page = $request->page ?? 1;

        $data = $this->controller->base;

        // Caché para categorías de blog (12 horas)
        $blogs_categories = Cache::remember('blogs_categories', 43200, function () use ($data) {
            return json_decode(Http::get("{$data['api']}blogs_categories"), true);
        });

        // Mantener también el formato de objeto para vista
        $data["blogs_categories"] = json_decode(json_encode($blogs_categories));

        // Encontrar ID de categoría
        $found_key = array_search($category, array_column($blogs_categories, "name"));
        $category_id = ($found_key !== false) ? $blogs_categories[$found_key]["id"] : $category;

        // Caché para artículos (30 minutos)
        $cacheKey = "blog_articles_{$category_id}_{$criteria}_page_{$page}";
        $data["articles"] = Cache::remember($cacheKey, 1800, function () use ($data, $category_id, $criteria, $request, $page) {
            $endpoint = "{$data['api']}get_blogs/{$category_id}/{$criteria}";
            if (isset($request->page)) {
                $endpoint .= "?page={$request->page}";
            }
            return json_decode(Http::get($endpoint));
        });

        // Caché para configuración del blog (6 horas)
        $data["blog_config"] = Cache::remember('blog_config', 21600, function () use ($data) {
            return json_decode(Http::get("{$data['api']}get_blog_config"));
        });

        // Caché para artículos recientes (1 hora)
        $data["articles_recent"] = Cache::remember('articles_recent', 3600, function () use ($data) {
            return json_decode(Http::get("{$data['api']}get_blogs_recent"));
        });

        // Breadcrumbs
        $breadcrumbs = [
            ["name" => config('config_page.app_name'), "href" => config('config_page.url')],
            ["name" => "Blog", "href" => "/blog"]
        ];

        if (!empty($category) && $category != " ") {
            array_push($breadcrumbs, ["name" => $category, "href" => null]);
        }

        $data["breadcrumbs"] = $breadcrumbs;
        $data["title"] = "Blog";

        return view('blog.index', $data);
    }

    /**
     * Mostrar detalles de un artículo de blog
     */
    public function details(Request $request)
    {
        $data = $this->controller->base;
        $blog_id = $request->blog_id;

        // Caché para artículo individual (2 horas)
        $data["article"] = Cache::remember("blog_article_{$blog_id}", 7200, function () use ($data, $blog_id) {
            return json_decode(Http::get("{$data['api']}get_blog/{$blog_id}"));
        });

        // Caché para artículos recientes (1 hora) - reutilizando la caché del método index
        $data["articles_recent"] = Cache::remember('articles_recent', 3600, function () use ($data) {
            return json_decode(Http::get("{$data['api']}get_blogs_recent"));
        });

        // Caché para productos destacados (3 horas)
        $data["featuredProducts"] = Cache::remember('featured_products', 10800, function () use ($data) {
            return json_decode(Http::get("{$data['api']}get_featured_products"));
        });

        // Caché para categorías de blog (12 horas) - reutilizando la caché del método index
        $data["blogs_categories"] = Cache::remember('blogs_categories', 43200, function () use ($data) {
            return json_decode(Http::get("{$data['api']}blogs_categories"));
        });

        // URL categoría
        $url_cat = urlencode($data['article']->categories_name ?? '');

        // Breadcrumbs
        $data["breadcrumbs"] = [
            ["name" => config('config_page.app_name'), "href" => config('config_page.url')],
            ["name" => "Blog", "href" => "/blog"],
            ["name" => $data["article"]->categories_name ?? '', "href" => "/blog?category={$url_cat}"],
            ["name" => $data["article"]->name ?? '', "href" => null],
        ];

        $data["title"] = "Blog Details";

        return view('blog.details', $data);
    }

}
