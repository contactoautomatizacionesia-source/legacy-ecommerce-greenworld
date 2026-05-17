<?php

namespace App\Providers;

use App\Models\Account;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;

class AuthServiceProvider extends ServiceProvider
{
   /**
    * Register any application services.
    *
    * @return void
    */
   public function register() {
      //
   }

   /**
    * Boot the authentication services for the application.
    *
    * @return void
    */
   public function boot() {
      $this->app['auth']->viaRequest('api', function (Request $request) {
         if (session_status() != PHP_SESSION_ACTIVE) {
            session_start();
         }
         
         if (isset($_SESSION["user"])) {
            $user = json_decode($_SESSION["user"]);
            if ($user->email && $user->password) {
               $account = Account::where("email", $user->email)
                  ->where("password", $user->password)
                  ->where("active", 1)
                  ->first();

               return $account;
            } else {
               return null;
            }
         } elseif ($request->input("email") !== null && $request->input("password") !== null) {
            $account = Account::where("email", $request->input("email"))
            ->where("password", md5($request->input("password")))
            ->where("active", 1)
            ->first();

            return $account;
         } else {
            return null;
         }
      });
   }
}
