<?php

namespace App\Http\Controllers;

use App\Models\Procedure;

class ProcedureController extends Controller
{
    public function show(Procedure $procedure)
    {
        return [
            "id"    => $procedure->id,
            "name"  => $procedure->name,

            // PDF výsledek
            "result" => optional(
                $procedure->getFirstMedia('result_pdf')
            )->getUrl(),

            // RTG obrázky
            "images" => $procedure->getMedia('xray_images')
                ->map(fn($m) => $m->getUrl()),
        ];
    }
}
