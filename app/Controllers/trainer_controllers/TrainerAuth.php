<?php

namespace App\Controllers\trainer_controllers;
use App\Controllers\BaseController;

class TrainerAuth extends BaseController
{
    public function login_page()
    {
        $session = session();
        if ($session->get('isTrainerLoggedIn')) {
            return redirect()->to('/trainer_dashboard');
        }
        return view('trainer_files/login');
    }

    public function auth_login()
    {
        $session = session();
        $db = \Config\Database::connect();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $trainer = $db->table('Trainers')
                      ->where('email', $email)
                      ->get()
                      ->getRowArray();

        if ($trainer && password_verify($password, $trainer['password_hash'])) {
            if ($trainer['status'] !== 'Active') {
                 $session->setFlashdata('error', 'Your account is inactive. Please contact Admin.');
                 return redirect()->to('/trainer_login');
            }

            $session->set([
                'trainer_id' => $trainer['trainer_id'],
                'trainer_name' => $trainer['full_name'],
                'trainer_email' => $trainer['email'],
                'isTrainerLoggedIn' => true
            ]);
            return redirect()->to('/trainer_dashboard');
        } else {
            $session->setFlashdata('error', 'Invalid Email or Password');
            return redirect()->to('/trainer_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/trainer_login');
    }
}
