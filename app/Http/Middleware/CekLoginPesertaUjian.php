<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLoginPesertaUjian
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if(!session()->has('peserta_authen_id') || !session()->has('peserta_siap_ujian')){
            if($request->expectsJson()){
                return response()->json([
                    'success' => false,
                    'message' => 'Harap Login sebelum Mengerjakan ujian dengan akun peserta yang telah terdaftar'
                ], 401);
            }
            
            return redirect()->route('login')
                ->with('error', 'Silahkan Login terlebih dahulu');
        }
        return $next($request);
    }
}
