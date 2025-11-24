<?php

namespace App\Http\Controllers;

use App\Models\Examination;

class ExaminationController extends Controller
{
    public function show(Examination $examination)
    {
        return [
            "id"        => $examination->id,
            "date"      => $examination->date,
            "facility"  => $examination->facility->name,

            "procedures" => $examination->procedures()
                ->withCount(['media as media_count' => function ($q) {
                    $q->where('collection_name', 'xray_images');
                }])
                ->get()
                ->map(function ($p) {
                    return [
                        "id"    => $p->id,
                        "name"  => $p->name,
                        "media_count" => $p->media_count,      // ← toto Alpine potřebuje
                    ];
                })
        ];
    }
}
