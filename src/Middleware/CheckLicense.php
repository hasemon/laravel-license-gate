<?php

namespace Hasemon\LaravelLicenseGate\Middleware;

use Closure;
use Hasemon\LaravelLicenseGate\Actions\ValidateLicenseAction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLicense
{
    public function __construct(
        private readonly ValidateLicenseAction $validateLicenseAction,
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $next($request);
        }

        if (($this->validateLicenseAction)()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => (string) config('license-gate.json_error_message', 'License has expired.'),
            ], 403);
        }

        return redirect()->route((string) config('license-gate.redirect_route', 'license.expired'));
    }
}
