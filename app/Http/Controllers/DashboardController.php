<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Facility;
use App\Models\Examination;
use App\Models\Procedure;
use App\Models\ProcedureResult;


class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $facilities = Facility::whereHas('examinations', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['examinations.procedures' => function ($q) {
                $q->withCount(['media as media_count' => function ($q) {
                    $q->where('collection_name', 'xray_images');
                }]);
            }])
            ->get()
            ->map(function ($facility) {
                return [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'examinations' => $facility->examinations->map(function ($exam) {
                        return [
                            'id' => $exam->id,
                            'date' => $exam->date,
                            'procedures' => $exam->procedures->map(function ($procedure) {
                                return [
                                    'id' => $procedure->id,
                                    'name' => $procedure->name,
                                    'media_count' => $procedure->media_count,
                                ];
                            }),
                        ];
                    }),
                ];
            });

        return view('dashboard', compact('facilities'));
    }
}
