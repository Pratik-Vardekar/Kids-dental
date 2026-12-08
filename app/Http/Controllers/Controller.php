<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

abstract class Controller
{
    /**
     * Resolve the session ID from standard request headers, inputs, or cookies.
     */
    protected function getSessionId(Request $request): ?string
    {
        $sessionId = $request->header('session-id')
            ?: $request->header('session_id')
            ?: $request->input('session_id')
            ?: $request->input('sessionId')
            ?: $request->input('session-id')
            ?: $request->cookie('session_id');

        if (!is_string($sessionId)) {
            return null;
        }

        $sessionId = trim($sessionId);

        return $sessionId !== '' ? $sessionId : null;
    }

    /**
     * Resolve authenticated API user from Sanctum Bearer token, user_id, or session_id.
     */
    protected function resolveApiUser(Request $request): ?User
    {
        $user = auth('sanctum')->user() ?? auth()->user();
        if ($user instanceof User) {
            return $user;
        }

        $bearerToken = $request->bearerToken();
        if ($bearerToken) {
            $accessToken = PersonalAccessToken::findToken($bearerToken);
            if ($accessToken && $accessToken->tokenable instanceof User) {
                return $accessToken->tokenable;
            }
        }

        $uid = $request->input('user_id') ?? $request->header('user_id');
        if (!empty($uid) && is_numeric($uid)) {
            return User::find((int) $uid);
        }

        $sid = $this->getSessionId($request);
        if ($sid && str_starts_with($sid, 'user_')) {
            $extractedId = substr($sid, 5);
            if (is_numeric($extractedId)) {
                return User::find((int) $extractedId);
            }
        }

        return null;
    }
}
