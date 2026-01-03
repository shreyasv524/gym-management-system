<?php

namespace App\Controllers\admin_controllers;
use App\Controllers\BaseController;

class index extends BaseController
{
    // ===========================
    // Authentication Methods
    // ===========================
    
    public function login_page() 
    { 
        if (session()->get('isLoggedIn')) return redirect()->to('/admin_dashboard');
        return view('admin_files/login'); 
    }
    
    public function register_page() 
    { 
        if (session()->get('isLoggedIn')) return redirect()->to('/admin_dashboard');
        return view('admin_files/register'); 
    }

    public function auth_register()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('Admins');

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $builder->insert($data);
        return redirect()->to('/login');
    }

    public function auth_login()
    {
        $session = session();
        $db = \Config\Database::connect();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $db->table('Admins')->where('email', $email)->get()->getRowArray();

        if ($user && password_verify($password, $user['password_hash'])) {
            $session->set([
                'admin_id' => $user['admin_id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'isLoggedIn' => true
            ]);
            return redirect()->to('/admin_dashboard');
        } else {
            $session->setFlashdata('error', 'Invalid Email or Password');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // ===========================
    // Dashboard & Features
    // ===========================

    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');
        $adminId = $session->get('admin_id');

        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // Stats (Filtered by Admin ID)
        $memberCount = $db->table('Members')->where('created_by_admin_id', $adminId)->countAllResults();
        // Stats (Filtered by Admin ID)
        $memberCount = $db->table('Members')->where('created_by_admin_id', $adminId)->countAllResults();
        $trainerCount = $db->table('Trainers')->where('created_by_admin_id', $adminId)->countAllResults();
        
        // Attendance - Filtered by trainers created by this admin
        
        // Attendance - Filtered by trainers created by this admin
        // We join to check the creator of the trainer being marked
        $attendanceCount = $db->query("
            SELECT COUNT(*) as count 
            FROM TrainerAttendance ta
            JOIN Trainers t ON ta.trainer_id = t.trainer_id
            WHERE ta.date = '$today' AND ta.status = 'Present' AND t.created_by_admin_id = $adminId
        ")->getRow()->count;

        // Chart Data (Filtered)
        $year = date('Y');
        $chartQuery = $db->query("SELECT MONTH(join_date) as month, COUNT(*) as count FROM Members WHERE YEAR(join_date) = '$year' AND created_by_admin_id = $adminId GROUP BY MONTH(join_date) ORDER BY month ASC");
        $chartResults = $chartQuery->getResultArray();
        
        $monthlyCounts = array_fill(0, 12, 0); 
        foreach ($chartResults as $row) {
            $monthlyCounts[$row['month'] - 1] = $row['count'];
        }

        // Recent Activity (Filtered)
        $recentQuery = $db->query("SELECT * FROM Members WHERE created_by_admin_id = $adminId ORDER BY join_date DESC LIMIT 5");
        $recentActivity = $recentQuery->getResultArray();

        $data = [
            'memberCount' => $memberCount,
            'trainerCount' => $trainerCount,
            'attendanceCount' => $attendanceCount,
            'monthlyCounts' => $monthlyCounts,
            'recentActivity' => $recentActivity,
            'adminName' => $session->get('full_name')
        ];
        
        return view('admin_files\admin_index', $data);
    }
    
    public function trainers()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');
        
        $db = \Config\Database::connect();
        // Filter Trainers by Admin ID
        $query = $db->table('Trainers')->where('created_by_admin_id', $session->get('admin_id'))->get();
        $data['trainers'] = $query->getResultArray();
        $data['adminName'] = $session->get('full_name');
        return view('admin_files\trainer_page', $data);
    }

    public function member()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        // Filter Members by Admin ID
        $query = $db->table('Members')->where('created_by_admin_id', $session->get('admin_id'))->get();
        $data['members'] = $query->getResultArray();

        // Fetch Trainers for the dropdown (Active only)
        $trainerQuery = $db->table('Trainers')
                           ->where('created_by_admin_id', $session->get('admin_id'))
                           ->get();
        $data['trainers'] = $trainerQuery->getResultArray();
        $data['adminName'] = $session->get('full_name');
        
        return view('admin_files\member_page', $data);
    }

    public function add_trainer()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $builder = $db->table('Trainers');

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'specialization' => $this->request->getPost('specialization'),
            'experience_years' => $this->request->getPost('experience_years'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'joined_date' => date('Y-m-d'),
            'status' => 'Active',
            'created_by_admin_id' => $session->get('admin_id') 
        ];

        $builder->insert($data);
        return redirect()->to('/trainer');
    }

    public function delete_trainer($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Delete Attendance Records
        $db->table('TrainerAttendance')->where('trainer_id', $id)->delete();

        // 2. Unassign Members (Set assigned_trainer_id to NULL)
        $db->table('Members')->where('assigned_trainer_id', $id)->update(['assigned_trainer_id' => null]);
        
        // 3. Delete Trainer (Only if owned by this admin)
        $db->table('Trainers')->where('trainer_id', $id)->where('created_by_admin_id', $session->get('admin_id'))->delete();
        
        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            $session->setFlashdata('error', 'Failed to delete trainer.');
        } else {
            $session->setFlashdata('success', 'Trainer deleted successfully.');
        }

        return redirect()->to('/trainer');
    }

    public function add_member()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $builder = $db->table('Members');

        $trainer_id = $this->request->getPost('assigned_trainer_id');
        
        // Logic: Check if trainer has reached 5 member limit
        if (!empty($trainer_id)) {
            $current_members = $db->table('Members')
                                  ->where('assigned_trainer_id', $trainer_id)
                                  ->countAllResults();
            
            if ($current_members >= 5) {
                $session->setFlashdata('error', 'This trainer already has 5 members assigned. Please select another trainer.');
                return redirect()->to('/member');
            }
        }

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'fitness_goal' => $this->request->getPost('fitness_goal'),
            'address' => $this->request->getPost('address'),
            'age' => $this->request->getPost('age'),
            'weight_kg' => $this->request->getPost('weight_kg'),
            'height_cm' => $this->request->getPost('height_cm'),
            'assigned_trainer_id' => !empty($trainer_id) ? $trainer_id : null,
            'gym_package' => $this->request->getPost('gym_package'),
            'amount' => $this->request->getPost('amount'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'join_date' => date('Y-m-d'),
            'created_by_admin_id' => $session->get('admin_id')
        ];

        $builder->insert($data);
        return redirect()->to('/member');
    }

    public function delete_member($id)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        // Only delete if owned by this admin
        $db->table('Members')->where('member_id', $id)->where('created_by_admin_id', $session->get('admin_id'))->delete();
        return redirect()->to('/member');
    }

     public function trainer_attendence()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $adminId = $session->get('admin_id');
        
        // 1. Fetch Attendance Records (Filtered by Admin's trainers)
        $query = $db->query("
            SELECT ta.*, t.full_name 
            FROM TrainerAttendance ta 
            JOIN Trainers t ON ta.trainer_id = t.trainer_id 
            WHERE t.created_by_admin_id = $adminId
            ORDER BY ta.date DESC
        ");
        $data['attendance'] = $query->getResultArray();
        
        // 2. Fetch All Trainers (Filtered)
        $trainerQuery = $db->query("SELECT trainer_id, full_name FROM Trainers WHERE created_by_admin_id = $adminId");
        $data['trainers'] = $trainerQuery->getResultArray();
        $data['adminName'] = $session->get('full_name');

        return view('admin_files\trainer_attendence', $data);
    }

    public function mark_attendance()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) return redirect()->to('/login');

        $db = \Config\Database::connect();
        $builder = $db->table('TrainerAttendance');

        $data = [
            'trainer_id' => $this->request->getPost('trainer_id'),
            'date' => $this->request->getPost('date'),
            'status' => $this->request->getPost('status'),
            'check_in_time' => $this->request->getPost('check_in_time') ?: null,
            'check_out_time' => $this->request->getPost('check_out_time') ?: null,
            // You might want to track who marked it: 'marked_by_admin_id' => $session->get('admin_id')
        ];

        $builder->insert($data);
        return redirect()->to('/trainer_attendence');
    }
}
