<?php

class HomeController extends Controller {
    
    public function index() {
        if ($this->isLoggedIn()) {
            // Redirect logged-in users to items page
            $this->redirect('/items');
        }
        
        // Show landing page for non-logged-in users
        $this->render('home/landing', [
            'title' => 'Welcome to BRAC University Lost & Found'
        ]);
    }
}
