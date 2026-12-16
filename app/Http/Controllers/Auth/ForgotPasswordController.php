<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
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
     * Temporal: muestra el error directamente en pantalla para depurar el 500 en Vercel.
     */
    public function sendResetLinkEmail(Request $request)
    {
        try {
            return $this->traitSendResetLinkEmail($request);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            return response(
                get_class($e) . ': ' . $e->getMessage() . "\nEn: " . $e->getFile() . ':' . $e->getLine(),
                500,
                ['Content-Type' => 'text/plain; charset=UTF-8']
            );
        }
    }
}
