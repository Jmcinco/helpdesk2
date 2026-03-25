<?php

namespace App\Controllers;

use App\Models\UserModel;
use Google_Client;
use Google_Service_Oauth2;

class AuthController extends BaseController
{
    protected Google_Client $client;
    protected UserModel $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = session();

        $this->client = new Google_Client();
        $this->client->setClientId(env('googleClientId'));
        $this->client->setClientSecret(env('googleClientSecret'));
        $this->client->setRedirectUri(base_url('auth/googleCallBack'));
        $this->client->addScope(['email', 'profile']);
        $this->client->setPrompt('select_account');
    }

    public function testSession()
    {
        // Test endpoint to check if sessions are working
        $this->session->set('test_key', 'test_value_' . time());
        $testValue = $this->session->get('test_key');

        echo "<h1>Session Test</h1>";
        echo "<p>Session ID: " . session_id() . "</p>";
        echo "<p>Test value set: test_value_" . time() . "</p>";
        echo "<p>Test value retrieved: " . ($testValue ?? 'NULL') . "</p>";
        echo "<p>All session data: <pre>" . print_r($this->session->get(), true) . "</pre></p>";
        echo "<p>Session save path: " . session_save_path() . "</p>";
        echo "<p>Cookie params: <pre>" . print_r(session_get_cookie_params(), true) . "</pre></p>";
        die();
    }

    public function login()
    {
        // Handle GET request (show login page)
        if ($this->request->getMethod() === 'get') {
            if ($this->request->getGet('session_expired') === '1') {
                $this->session->destroy();
            }

            return view('Login');
        }

        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            log_message('info', 'Login attempt for email: ' . $email);

            if (empty($email) || empty($password)) {
                log_message('warning', 'Login failed: Empty email or password');
                return redirect()->to('/auth/login')
                    ->with('error', 'Please enter both email and password.');
            }

            $user = $this->userModel
                ->where('LOWER(emailAddress)', strtolower(trim($email)))
                ->first();

            if (!$user) {
                log_message('warning', 'Login failed: User not found for email: ' . $email);
                return redirect()->to('/auth/login')
                    ->with('error', 'Invalid email or password.');
            }

            log_message('info', 'User found: ID=' . $user['user_id'] . ', Role=' . $user['role']);

            if (empty($user['password'])) {
                log_message('warning', 'Login failed: No password set for user: ' . $email);
                return redirect()->to('/auth/login')
                    ->with('error', 'This account does not have a password set. Please use Google Sign-in or contact an administrator.');
            }

            log_message('info', 'Password hash exists, verifying...');

            if (!password_verify($password, $user['password'])) {
                log_message('warning', 'Login failed: Invalid password for user: ' . $email);
                return redirect()->to('/auth/login')
                    ->with('error', 'Invalid email or password.');
            }

            log_message('info', 'Password verified successfully');

            $userWithDivision = $this->userModel->getUserWithDivision((int) $user['user_id']);

            $fullName = trim(
                ($user['lastName'] ?? '') . ', ' .
                ($user['firstName'] ?? '') . ' ' .
                ($user['middleInitial'] ?? '')
            );

            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            $this->session->set([
                'isLoggedIn'      => true,
                'user_id'         => $user['user_id'],
                'email'           => $user['emailAddress'],
                'role'            => $user['role'],
                'name'            => $fullName,
                'firstName'       => $user['firstName'] ?? '',
                'lastName'        => $user['lastName'] ?? '',
                'middleInitial'   => $user['middleInitial'] ?? '',
                'div_id'          => $user['div_id'] ?? '',
                'divisionName'    => $userWithDivision['divisionName'] ?? 'N/A',
                'roleDisplayName' => $roleDisplayName,
            ]);

            // Regenerate session ID after setting data to prevent session fixation
            $this->session->regenerate();

            return $this->userModel->redirectUserByRole($user);
        }

        return view('Login');
    }

    public function googleLogin()
    {
        if ($this->session->get('isLoggedIn')) {
            $userId = $this->session->get('user_id');

            if ($userId) {
                $user = $this->userModel->find($userId);

                if ($user) {
                    return $this->userModel->redirectUserByRole($user);
                }
            }
        }

        return redirect()->to($this->client->createAuthUrl());
    }

    public function googleCallBack()
    {
        $code = $this->request->getGet('code');

        if (! $code) {
            return redirect()->to('/auth/login')
                ->with('error', 'Authentication failed.');
        }

        $token = $this->client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            return redirect()->to('/auth/login')
                ->with('error', 'Invalid authentication token.');
        }

        $this->client->setAccessToken($token);

        $oauth      = new Google_Service_Oauth2($this->client);
        $googleUser = $oauth->userinfo->get();
        $email      = strtolower(trim($googleUser->email ?? ''));

        if ($email === '') {
            return redirect()->to('/auth/login')
                ->with('error', 'Unable to retrieve email.');
        }

        $user = $this->userModel
            ->where('LOWER(emailAddress)', $email)
            ->first();

        if (! $user) {
            return redirect()->to('/auth/login')
                ->with('error', 'Unauthorized access.');
        }

        $userWithDivision = $this->userModel->getUserWithDivision((int) $user['user_id']);

        $fullName = trim(
            ($user['lastName'] ?? '') . ', ' .
            ($user['firstName'] ?? '') . ' ' .
            ($user['middleInitial'] ?? '')
        );

        $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

        $this->session->set([
            'isLoggedIn'      => true,
            'user_id'         => $user['user_id'],
            'email'           => $user['emailAddress'],
            'password'        => $user['password'],
            'role'            => $user['role'],
            'name'            => $fullName,
            'firstName'       => $user['firstName'] ?? '',
            'lastName'        => $user['lastName'] ?? '',
            'middleInitial'   => $user['middleInitial'] ?? '',
            'div_id'          => $user['div_id'] ?? '',
            'divisionName'    => $userWithDivision['divisionName'] ?? 'N/A',
            'roleDisplayName' => $roleDisplayName,
        ]);

        // Regenerate session ID after setting data to prevent session fixation
        $this->session->regenerate();

        return $this->userModel->redirectUserByRole($user);
    }

    public function googleLogout()
    {
        $this->session->destroy();

        return redirect()->to('/auth/login')
            ->with('message', 'You have been logged out.');
    }
}