<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'admin_controllers\index::login_page');
$routes->get('/register', 'admin_controllers\index::register_page');
$routes->post('/auth_login', 'admin_controllers\index::auth_login');
$routes->post('/auth_register', 'admin_controllers\index::auth_register');
$routes->get('/logout', 'admin_controllers\index::logout');

$routes->get('/admin_dashboard', 'admin_controllers\index::index');
$routes->get('/trainer', 'admin_controllers\index::trainers');
$routes->post('/add_trainer', 'admin_controllers\index::add_trainer');
$routes->get('/delete_trainer/(:num)', 'admin_controllers\index::delete_trainer/$1');
$routes->post('/add_member', 'admin_controllers\index::add_member');
$routes->get('/delete_member/(:num)', 'admin_controllers\index::delete_member/$1');
$routes->post('/mark_attendance', 'admin_controllers\index::mark_attendance');
$routes->get('/member', 'admin_controllers\index::member');
$routes->get('/trainer_attendence', 'admin_controllers\index::trainer_attendence');
$routes->get('/trainer_login', 'trainer_controllers\TrainerAuth::login_page');
$routes->post('/trainer_auth_login', 'trainer_controllers\TrainerAuth::auth_login');
$routes->get('/trainer_logout', 'trainer_controllers\TrainerAuth::logout');
$routes->post('/add_task', 'trainer_controllers\trainer::add_task');

$routes->get('/trainer_dashboard', 'trainer_controllers\trainer::index');
$routes->get('/trainer_member', 'trainer_controllers\trainer::trainers_member');
$routes->get('/member_progress', 'trainer_controllers\trainer::member_progress');
$routes->get('/member_task', 'trainer_controllers\trainer::member_task');
$routes->get('/member_dashboard', 'member_controllers\member::index');
$routes->get('/member_profile', 'member_controllers\member::member_profile');
$routes->get('/member_login', 'member_controllers\member::member_login');
$routes->post('/member_auth', 'member_controllers\member::auth_login');
$routes->get('/member_logout', 'member_controllers\member::logout');
$routes->post('/update_task_status', 'member_controllers\member::update_task_status');
$routes->post('/update_profile', 'member_controllers\member::update_profile');
$routes->get('/member_register', 'member_controllers\member::member_register');
