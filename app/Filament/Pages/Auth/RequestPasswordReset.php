<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as PasswordRequest;

class RequestPasswordReset extends PasswordRequest
{
	protected string $view = 'filament.pages.auth.request-password-reset';
}
