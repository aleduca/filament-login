<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register as UserRegister;

class Register extends UserRegister
{
	public $name;
	public $email;
	public $password;
	public $password_confirmation;
	protected string $view = 'filament.pages.auth.register';

	public function registerUser()
	{
	}
}
