<?php
/**
 * Home Controller
 * Controller untuk halaman utama
 */

class HomeController extends Controller
{
    /**
     * Index - redirect ke login atau dashboard
     */
    public function index()
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        } else {
            $this->redirect('login');
        }
    }
}

