<?php

namespace App\Controllers\trainer_controllers;
use App\Controllers\BaseController;
class trainer extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        $trainerId = $session->get('trainer_id');
        $today = date('Y-m-d');

        // 1. Stats: Assigned Members
        $memberCount = $db->table('Members')->where('assigned_trainer_id', $trainerId)->countAllResults();
        
        // 2. Stats: Today's Task Progress
        $totalTasksToday = $db->table('MemberTasks')
                              ->where('assigned_by_trainer_id', $trainerId)
                              ->where('task_date', $today)
                              ->countAllResults();
                              
        $completedTasksToday = $db->table('MemberTasks')
                                  ->where('assigned_by_trainer_id', $trainerId)
                                  ->where('task_date', $today)
                                  ->where('is_completed', 1)
                                  ->countAllResults();

        // 3. Stats for Graph: Member-wise Task Completion
        $memberStats = $db->table('Members')
                          ->select('Members.full_name, 
                                    SUM(CASE WHEN MemberTasks.is_completed = 1 THEN 1 ELSE 0 END) as completed,
                                    SUM(CASE WHEN MemberTasks.is_completed = 0 THEN 1 ELSE 0 END) as pending')
                          ->join('MemberTasks', 'Members.member_id = MemberTasks.member_id', 'left')
                          ->where('Members.assigned_trainer_id', $trainerId)
                          ->groupBy('Members.member_id')
                          ->get()->getResultArray();

        $data = [
            'trainerName' => $session->get('trainer_name'),
            'memberCount' => $memberCount,
            'taskProgress' => "$completedTasksToday/$totalTasksToday",
            'memberStats' => $memberStats,
            'pendingCount' => $totalTasksToday - $completedTasksToday
        ];

        return view('trainer_files\trainer_index', $data);
    }
    public function trainers_member()
    {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        $trainerId = $session->get('trainer_id');

        $query = $db->table('Members')->where('assigned_trainer_id', $trainerId)->get();
        $data['members'] = $query->getResultArray();

        $data['trainerName'] = $session->get('trainer_name');
        return view('trainer_files\trainer_member', $data);
    }
    public function member_progress()
    {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        $trainerId = $session->get('trainer_id');
        
        // 1. Fetch All Assigned Members for Dropdown
        $query = $db->table('Members')->where('assigned_trainer_id', $trainerId)->get();
        $data['allMembers'] = $query->getResultArray();
        
        // 2. Identify Selected Member
        $selectedMemberId = $this->request->getVar('id');
        $selectedMember = null;

        if ($selectedMemberId) {
            // Verify this member belongs to this trainer
            $selectedMember = $db->table('Members')
                                 ->where('member_id', $selectedMemberId)
                                 ->where('assigned_trainer_id', $trainerId)
                                 ->get()->getRowArray();
        } elseif (!empty($data['allMembers'])) {
            // Default to first member
            $selectedMember = $data['allMembers'][0];
        }

        // 3. Calculate Stats
        $bmi = 0;
        $completedTasks = 0;
        $pendingTasks = 0;
        
        if ($selectedMember) {
            if ($selectedMember['height_cm'] > 0 && $selectedMember['weight_kg'] > 0) {
                $heightM = $selectedMember['height_cm'] / 100;
                $bmi = $selectedMember['weight_kg'] / ($heightM * $heightM);
            }
            
            // Fetch Task Stats
            $completedTasks = $db->table('MemberTasks')
                                 ->where('member_id', $selectedMember['member_id'])
                                 ->where('is_completed', 1)
                                 ->countAllResults();
                                 
            $pendingTasks = $db->table('MemberTasks')
                                 ->where('member_id', $selectedMember['member_id'])
                                 ->where('is_completed', 0)
                                 ->countAllResults();
        }

        $data['selectedMember'] = $selectedMember;
        $data['bmi'] = number_format($bmi, 1);
        $data['completedTasks'] = $completedTasks;
        $data['pendingTasks'] = $pendingTasks;
        
        $data['trainerName'] = $session->get('trainer_name');
        return view('trainer_files\member_progress', $data);
    }

    public function update_stats() {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        
        $memberId = $this->request->getPost('member_id');
        $newWeight = $this->request->getPost('weight');
        $date = $this->request->getPost('date');
        
        // 1. Insert into History
        $db->table('WeightHistory')->insert([
            'member_id' => $memberId,
            'weight_kg' => $newWeight,
            'recorded_date' => $date
        ]);
        
        // 2. Update Member Current Weight
        $db->table('Members')->where('member_id', $memberId)->update(['weight_kg' => $newWeight]);
        
        return redirect()->to('/member_progress?id=' . $memberId);
    }
     public function member_task()
    {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        $trainerId = $session->get('trainer_id');
        
        // 1. Fetch Assigned Members for Dropdown
        $query = $db->table('Members')->where('assigned_trainer_id', $trainerId)->get();
        $data['allMembers'] = $query->getResultArray();
        
        // 2. Identify Selected Member
        $selectedMemberId = $this->request->getVar('id');
        $selectedMember = null;
        $tasks = [];

        if ($selectedMemberId) {
            $selectedMember = $db->table('Members')
                                 ->where('member_id', $selectedMemberId)
                                 ->where('assigned_trainer_id', $trainerId)
                                 ->get()->getRowArray();
                                 
            if ($selectedMember) {
                // 3. Fetch Tasks for Selected Member
                $tasks = $db->table('MemberTasks')
                            ->where('member_id', $selectedMemberId)
                            ->orderBy('task_date', 'DESC')
                            ->get()->getResultArray();
            }
        } elseif (!empty($data['allMembers'])) {
             // Optional: Default to first member? Or show "Select Member" state. 
             // Let's default to first member for better UX
             $selectedMember = $data['allMembers'][0];
             $tasks = $db->table('MemberTasks')
                            ->where('member_id', $selectedMember['member_id'])
                            ->orderBy('task_date', 'DESC')
                            ->get()->getResultArray();
        }

        $data['selectedMember'] = $selectedMember;
        $data['tasks'] = $tasks;
        
        $data['trainerName'] = $session->get('trainer_name');
        return view('trainer_files\member_task', $data);
    }

    public function add_task() {
        $session = session();
        if (!$session->get('isTrainerLoggedIn')) return redirect()->to('/trainer_login');
        
        $db = \Config\Database::connect();
        $trainerId = $session->get('trainer_id');
        
        $memberId = $this->request->getPost('member_id');
        $description = $this->request->getPost('description');
        $date = $this->request->getPost('date');
        $type = $this->request->getPost('type');
        
        $data = [
            'member_id' => $memberId,
            'assigned_by_trainer_id' => $trainerId,
            'description' => $description,
            'task_date' => $date,
            'task_type' => $type,
            'is_completed' => 0
        ];
        
        $db->table('MemberTasks')->insert($data);
        
        return redirect()->to('/member_task?id=' . $memberId);
    }
    
}
