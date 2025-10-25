<?php namespace App\Controllers;

use App\Models\Login;

/**
 * Controlador principal del sitio.
 *
 * @package App\Controllers
 */
class Home extends BaseController
{
    /**
     * Muestra la página de bienvenida.
     *
     * @return string
     */
    public function index()
    {
        $model = new Login();
        $user = $model->getSampleUser();
        return view('welcome_message', ['user' => $user]);
    }
}
