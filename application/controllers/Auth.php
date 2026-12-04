<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Auth extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model', 'userModel');
	}

	/**
	 * Display admin login page or authenticate submitted credentials.
	 */
	public function login(): void
	{
		if ($this->session->userdata('user_id')) {
			redirect('dashboard');
			return;
		}

		$error = null;
		$oldEmail = '';

		if ($this->input->method(true) === 'POST') {
			$email = trim((string) $this->input->post('email', true));
			$password = (string) $this->input->post('password', false);
			$oldEmail = $email;

			if ($email === '' || $password === '') {
				$error = 'Email dan password wajib diisi.';
			} else {
				$user = $this->userModel->findActiveByEmail($email);
				if ($user && password_verify($password, (string) $user->password)) {
					$this->session->sess_regenerate(true);
					$this->session->set_userdata([
						'user_id'    => (int) $user->id,
						'user_name'  => (string) $user->name,
						'user_email' => (string) $user->email,
						'user_role'  => (string) $user->role,
						'logged_in'  => true,
					]);
					redirect('dashboard');
					return;
				}
				$error = 'Email atau password salah, atau akun tidak aktif.';
			}
		}

		$this->render('auth/login', [
			'title'     => 'Sign In — RentCar Admin',
			'error'     => $error,
			'old_email' => $oldEmail,
			'flash_ok'  => $this->session->flashdata('auth_success'),
		]);
	}

	/**
	 * Log out current admin session and redirect to login.
	 */
	public function logout(): void
	{
		$this->session->unset_userdata(['user_id', 'user_name', 'user_email', 'user_role', 'logged_in']);
		$this->session->sess_regenerate(true);
		$this->session->set_flashdata('auth_success', 'Anda telah berhasil keluar dari panel RentCar.');
		redirect('login');
	}
}
