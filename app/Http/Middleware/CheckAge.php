<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    public function handle(Request $request, Closure $next): Response
    {
        // kalau ada ?age= di URL, simpan ke session
        if ($request->query('age') !== null) {
            session(['age' => (int) $request->query('age')]);
        }

        $age = session('age');

        if ($age === null) {
            return redirect('/produk/input-usia');
        }

        if ($age < 17) {
            return response('Akses ditolak: usia minimal 17 tahun.', 403);
        }

        return $next($request);
    }
}