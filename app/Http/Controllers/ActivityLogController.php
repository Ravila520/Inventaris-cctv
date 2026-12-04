<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    private function getCurrentPeriod()
    {
        $bulanIndonesia = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthNum = (int)date('n');
        $year = date('Y');
        return ($bulanIndonesia[$monthNum] ?? date('F')) . ' ' . $year;
    }

    public function index(Request $request)
    {
        $currentPeriod = $this->getCurrentPeriod();
        $selectedPeriod = $request->get('period', $currentPeriod);
        $search = $request->get('search');

        $query = ActivityLog::query();

        if ($selectedPeriod !== 'all' && !empty($selectedPeriod)) {
            $query->where('period', $selectedPeriod);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('technician_name', 'like', "%{$search}%")
                  ->orWhere('activity_description', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        $activities = $query->orderBy('activity_date', 'asc')->get();

        $availablePeriods = ActivityLog::select('period')
            ->whereNotNull('period')
            ->distinct()
            ->pluck('period')
            ->toArray();

        if (!in_array($currentPeriod, $availablePeriods)) {
            array_unshift($availablePeriods, $currentPeriod);
        }

        $totalActivities = ActivityLog::count();
        $periodActivities = $activities->count();

        // Hitung seluruh personil teknisi unik pada periode ini
        // Mendukung input multi-nama per baris (dipisahkan enter/baris baru, koma, atau titik-koma)
        $allTechnicians = [];
        foreach ($activities as $act) {
            if (!empty($act->technician_name)) {
                $lines = preg_split('/[\r\n,;]+/', $act->technician_name);
                foreach ($lines as $line) {
                    $cleanName = trim(ltrim(trim($line), "-*• \t\n\r\0\x0B"));
                    if (strlen($cleanName) >= 2) {
                        $allTechnicians[strtolower($cleanName)] = $cleanName;
                    }
                }
            }
        }
        $uniqueTechnicians = count($allTechnicians);

        return view('activities.index', compact(
            'activities',
            'currentPeriod',
            'selectedPeriod',
            'availablePeriods',
            'search',
            'totalActivities',
            'periodActivities',
            'uniqueTechnicians'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'technician_name' => 'required|string|max:255',
            'activity_date' => 'required|date|before_or_equal:today',
            'activity_description' => 'required|string',
            'remarks' => 'nullable|string',
            'period' => 'nullable|string|max:100',
        ], [
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi tanggal hari ini.',
        ]);

        if (empty($validated['period'])) {
            $date = Carbon::parse($validated['activity_date']);
            $bulanIndonesia = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $validated['period'] = ($bulanIndonesia[(int)$date->format('n')] ?? $date->format('F')) . ' ' . $date->format('Y');
        }

        if (!empty($validated['id'])) {
            $log = ActivityLog::findOrFail($validated['id']);
            $log->update($validated);
            $msg = 'Log aktivitas berhasil diperbarui!';
        } else {
            ActivityLog::create($validated);
            $msg = 'Log aktivitas baru berhasil ditambahkan!';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function destroy($id)
    {
        $log = ActivityLog::findOrFail($id);
        $log->delete();

        return redirect()->back()->with('success', 'Log aktivitas berhasil dihapus!');
    }
}
