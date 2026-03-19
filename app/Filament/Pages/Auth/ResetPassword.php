<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Http\Responses\Contracts\PasswordResetResponse;
use Filament\Auth\Pages\PasswordReset\ResetPassword as Reset;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResetPassword extends Reset
{
	protected string $view = 'filament.pages.auth.reset-password';

	public function resetPassword(): ?PasswordResetResponse
	{
		$validated = $this->validate([
			'password' => 'min:5|confirmed:passwordConfirmation',
			'passwordConfirmation' => 'min:5',
		]);

		dd($validated);

		return null;
	}

	// public function form(Schema $schema):Schema
	// {
	// 	return $schema
	// 		->components([
	// 			TextInput::make('email')->disabled()->label('E-mail'), // valor é pego da url
	// 			TextInput::make('password')->required()->password()->label('Password')->placeholder('Password')->revealable(),
	// 			TextInput::make('passwordConfirmation')->required()->password()->label('Confirm Password')->placeholder('Confirm your password')->revealable(),
	// 		]);
	// }
}
