<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Donor;

class StockController extends Controller
{
    // A blood group with fewer units than this is shown as "Low stock".
    public const LOW_STOCK_UNITS = 5;

    public function index()
    {
        // units per blood group and screening status
        $sums = Donation::selectRaw('blood_group, screening_status, SUM(units_collected) as units')
            ->groupBy('blood_group', 'screening_status')
            ->get();

        $donorCounts = Donor::approved()->selectRaw('blood_group, COUNT(*) as total')->groupBy('blood_group')->pluck('total', 'blood_group');

        $rows = [];
        foreach (Donor::BLOOD_GROUPS as $group) {
            $units = fn (string $status) => (int) $sums->where('blood_group', $group)->where('screening_status', $status)->sum('units');
            $cleared = $units('cleared');

            $rows[] = [
                'group' => $group,
                'cleared' => $cleared,
                'pending' => $units('pending'),
                'deferred' => $units('deferred'),
                'donors' => (int) ($donorCounts[$group] ?? 0),
                'level' => $cleared === 0 ? 'out' : ($cleared < self::LOW_STOCK_UNITS ? 'low' : 'ok'),
            ];
        }

        $rows = collect($rows);

        return view('stock.index', [
            'rows' => $rows,
            'totalCleared' => $rows->sum('cleared'),
            'totalPending' => $rows->sum('pending'),
            'atRisk' => $rows->whereIn('level', ['out', 'low'])->pluck('group')->all(),
            'lowLimit' => self::LOW_STOCK_UNITS,
            'maxUnits' => max(1, (int) $rows->max('cleared')),
        ]);
    }
}
