-- Gym Management System Database Schema
-- Database: gym_management

-- 1. Admins Table
CREATE TABLE Admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100), -- Added field
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Trainers Table
CREATE TABLE Trainers (
    trainer_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    specialization VARCHAR(100), -- e.g., Yoga, HIIT, Strength
    experience_years INT,
    phone VARCHAR(20),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    joined_date DATE,
    created_by_admin_id INT,
    FOREIGN KEY (created_by_admin_id) REFERENCES Admins(admin_id)
);

-- 3. Members Table
CREATE TABLE Members (
    member_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    age INT,
    weight_kg DECIMAL(5,2),
    height_cm DECIMAL(5,2),
    fitness_goal VARCHAR(255), -- e.g., "Lose 5kg", "Build Muscle"
    address TEXT,
    join_date DATE DEFAULT (CURRENT_DATE),
    assigned_trainer_id INT, -- Nullable if not assigned yet
    created_by_admin_id INT, -- Added field for Isolation
    FOREIGN KEY (assigned_trainer_id) REFERENCES Trainers(trainer_id),
    FOREIGN KEY (created_by_admin_id) REFERENCES Admins(admin_id)
);

-- 4. Trainer Attendance Table
CREATE TABLE TrainerAttendance (
    attendance_id INT PRIMARY KEY AUTO_INCREMENT,
    trainer_id INT NOT NULL,
    date DATE NOT NULL,
    check_in_time TIME,
    check_out_time TIME,
    status ENUM('Present', 'Absent', 'Leave') NOT NULL,
    marked_by_admin_id INT, -- Admin who marked/verified it
    FOREIGN KEY (trainer_id) REFERENCES Trainers(trainer_id),
    FOREIGN KEY (marked_by_admin_id) REFERENCES Admins(admin_id)
);

-- 5. Member Tasks Table (Daily Fitness Tracking)
CREATE TABLE MemberTasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    member_id INT NOT NULL,
    assigned_by_trainer_id INT, -- Nullable if member created it themselves
    description VARCHAR(255) NOT NULL, -- e.g., "Run 5km"
    task_date DATE NOT NULL,
    is_completed BOOLEAN DEFAULT FALSE,
    task_type ENUM('Workout', 'Diet', 'Hydration', 'Other') DEFAULT 'Workout',
    FOREIGN KEY (member_id) REFERENCES Members(member_id),
    FOREIGN KEY (assigned_by_trainer_id) REFERENCES Trainers(trainer_id)
);
