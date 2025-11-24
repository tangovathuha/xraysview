<?php

namespace App\Http\Controllers;

use App\Models\Procedure;

class ProcedureController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return Procedure::whereHas('examination', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with('examination.facility')
            ->get()
            ->map(function ($procedure) {
                return [
                    'id' => $procedure->id,
                    'name' => $procedure->name,
                    'facility' => $procedure->examination->facility->name,
                    'date' => $procedure->examination->date,
                ];
            });
    }

    public function show(Procedure $procedure)
    {
/*         $user = auth()->user();
        if ($procedure->examination->user_id !== $user->id) { //overi, ze procedures patri prihlasenemu uzivateli
            abort(403, 'Access denied.');
        } */

        return [ //vrati data - obr + vysledek
            'id' => $procedure->id,
            'name' => $procedure->name,

            // PDF výsledek
            'result' => optional(
                $procedure->getFirstMedia('result_pdf')
            )->getUrl(),

            // RTG obrázky
            'images' => $procedure->getMedia('xray_images')
                ->map(fn ($m) => $m->getUrl()),
        ];
    }
}
