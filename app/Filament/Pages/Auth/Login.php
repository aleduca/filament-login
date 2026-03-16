<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class Login extends BaseLogin
{
	protected string $view = 'filament.pages.auth.login';

	public $email;
	public $password;
	public $remember = false;

	public function form(Schema $schema): Schema
	{
		return $schema
			->components([
				TextInput::make('email')
				->label('Email'),

				TextInput::make('password')
				->password()
				->hint(filament()->hasPasswordReset() ? new HtmlString(Blade::render('<x-filament::link :href="filament()->getRequestPasswordResetUrl()"> {{ __(\'filament-panels::auth/pages/login.actions.request_password_reset.label\') }}</x-filament::link>')) : null)
				->label('Password'),

				$this->getRememberFormComponent(),
			]);
	}

	public function login()
	{
		$this->validate([
			'email' => ['required', 'email'],
			'password' => ['required'],
		]);

		if (!Auth::attempt([
			'email' => $this->email,
			'password' => $this->password,
		], $this->remember)) {
			$this->addError('email', 'Credenciais inválidas.');

			return;
		}

		session()->regenerate();

		return redirect()->intended('/admin');
	}
}
