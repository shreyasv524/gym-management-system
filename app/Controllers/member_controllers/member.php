<?php

namespace App\Controllers\member_controllers;
use App\Controllers\BaseController;
class member extends BaseController
{
    public function index()
    {
        $session = session();
        if(!$session->get('isMemberLoggedIn')) return redirect()->to('/member_login');
        
        $db = \Config\Database::connect();
        $memberId = $session->get('member_id');
        $today = date('Y-m-d');
        
        $todaysTasks = $db->table('MemberTasks')
                          ->where('member_id', $memberId)
                          ->where('task_date', $today)
                          ->get()->getResultArray();
        
        $data['memberName'] = $session->get('member_name');
        $data['todaysTasks'] = $todaysTasks;
        
        return view('member_files\member_index', $data);
    }
    public function member_profile()
    {
        $session = session();
        if(!$session->get('isMemberLoggedIn')) return redirect()->to('/member_login');
        
        $db = \Config\Database::connect();
        $memberId = $session->get('member_id');
        
        $memberData = $db->table('Members')->where('member_id', $memberId)->get()->getRowArray();
        
        $data['member'] = $memberData;
        
        return view('member_files\member_profile', $data);
    }
    public function member_login(): string
    {
        return view('member_files\member_login');
    }
    
    public function auth_login() {
        $session = session();
        $db = \Config\Database::connect();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $member = $db->table('Members')->where('email', $email)->get()->getRowArray();
        
        if($member) {
            if(password_verify($password, $member['password_hash'])) {
                $ses_data = [
                    'member_id' => $member['member_id'],
                    'member_name' => $member['full_name'],
                    'email' => $member['email'],
                    'isMemberLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/member_dashboard');
            } else {
                $session->setFlashdata('error', 'Invalid password.');
                return redirect()->to('/member_login');
            }
        } else {
            $session->setFlashdata('error', 'Email not found.');
            return redirect()->to('/member_login');
        }
    }

    public function logout() {
        $session = session();
        $session->destroy();
        return redirect()->to('/member_login');
    }

    public function update_task_status()
    {
        $session = session();
        if(!$session->get('isMemberLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON();
        $taskId = $json->taskId;
        $isCompleted = $json->isCompleted;

        $db = \Config\Database::connect();
        $builder = $db->table('MemberTasks');
        
        // Verify ownership
        $task = $builder->where('task_id', $taskId)
                        ->where('member_id', $session->get('member_id'))
                        ->get()->getRow();

        if ($task) {
            $builder->where('task_id', $taskId)
                    ->update(['is_completed' => $isCompleted]);
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Task not found or access denied']);
        }
    }

    public function update_profile()
    {
        $session = session();
        if(!$session->get('isMemberLoggedIn')) return redirect()->to('/member_login');

        $db = \Config\Database::connect();
        $memberId = $session->get('member_id');

        $data = [
            'phone_number' => $this->request->getPost('phone_number'),
            'age' => $this->request->getPost('age'),
            'weight_kg' => $this->request->getPost('weight_kg'),
            'fitness_goal' => $this->request->getPost('fitness_goal')
        ];

        $db->table('Members')->where('member_id', $memberId)->update($data);

        $session->setFlashdata('success', 'Profile updated successfully.');
        return redirect()->to('/member_profile');
    }

     public function member_register(): string
    {
        return view('member_files\member_register');
    }
    
}
