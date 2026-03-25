<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        // If user is already logged in, redirect to their dashboard
        if (session()->get('isLoggedIn')) {
            $userModel = new UserModel();
            $user = $userModel->find(session()->get('user_id'));

            if ($user) {
                return $userModel->redirectUserByRole($user);
            }
        }

        // Otherwise, show login page
        return view('Login');
    }
}
