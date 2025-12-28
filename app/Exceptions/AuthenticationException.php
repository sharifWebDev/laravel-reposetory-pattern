<?php

namespace App\Exceptions;

use Exception;

class AuthenticationException extends Exception
{
    protected $code = 401;

    protected $message = 'Authentication failed';
}

class InvalidCredentialsException extends AuthenticationException
{
    protected $message = 'Invalid credentials';
}

class EmailNotVerifiedException extends AuthenticationException
{
    protected $code = 403;

    protected $message = 'Email not verified';
}

class OtpException extends Exception
{
    protected $code = 400;

    protected $message = 'OTP error';
}

class InvalidOtpException extends OtpException
{
    protected $message = 'Invalid or expired OTP';
}

class RateLimitException extends OtpException
{
    protected $code = 429;

    protected $message = 'Please wait before requesting a new OTP';
}
