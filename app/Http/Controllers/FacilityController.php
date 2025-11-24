<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FacilityController extends Controller
{
    // Vrací zařízení, kde má uživatel vyšetření
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([], 401);
        }

        $facilityIds = DB::table('examinations')
            ->where('user_id', $user->id)
            ->pluck('facility_id')
            ->unique()
            ->toArray();

        if (empty($facilityIds)) {
            return [];
        }

        return Facility::whereIn('id', $facilityIds)
            ->with(['examinations' => function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orderBy('date', 'desc')
                    ->with('procedures');
            }])
            ->get();
    }
}
