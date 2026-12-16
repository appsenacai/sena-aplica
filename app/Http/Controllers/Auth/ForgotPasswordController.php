<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails {
        sendResetLinkEmail as protected traitSendResetLinkEmail;
    }

    /**
     * Registra un log corto en stderr (Vercel Logs) si falla el envío del correo de recuperación.
     */
    public function sendResetLinkEmail(Request $request)
    {
        try {
            return $this->traitSendResetLinkEmail($request);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('[PASSWORD_RESET_ERROR] ' . get_class($e) . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')');
            throw $e;
        }
    }
}
