<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Alternative;
use App\Models\Evaluation;
use App\Services\FuzzyTopsisService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SpkController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::with('evaluations')->get();
        $criterias = Criteria::all();
        $evaluations = Evaluation::all();

        $service = new FuzzyTopsisService();
        $scores = $service->calculate($alternatives, $criterias, $evaluations);

        $ranking = $alternatives->map(function ($alt) use ($scores) {
            $alt->score = $scores[$alt->id] ?? 0;
            return $alt;
        })->sortByDesc('score');

        return view('dashboard_spk', compact('ranking', 'criterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'val_*' => 'required|numeric|min:0.01',
        ]);

        $alternative = Alternative::create(['name' => $request->name]);
        $criterias = Criteria::all();

        foreach ($criterias as $criteria) {
            $val = $request->input("val_{$criteria->id}");
            Evaluation::create([
                'alternative_id' => $alternative->id,
                'criteria_id'    => $criteria->id,
                'f1' => $val * 0.95,
                'f2' => $val,
                'f3' => $val * 1.05
            ]);
        }
        return redirect('/')->with('success', 'Data berhasil disimpan!');
    }

    public function edit($id)
    {
        $alternative = Alternative::with('evaluations')->findOrFail($id);
        $criterias = Criteria::all();
        return view('edit_spk', compact('alternative', 'criterias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'f2_*' => 'required|numeric|min:0.01',
        ]);

        $alternative = Alternative::findOrFail($id);
        $alternative->update(['name' => $request->name]);

        foreach (Criteria::all() as $criteria) {
            $val = $request->input("f2_{$criteria->id}");
            if ($val !== null) {
                $evaluation = Evaluation::where('alternative_id', $id)
                    ->where('criteria_id', $criteria->id)
                    ->first();

                if ($evaluation) {
                    $evaluation->update([
                        'f1' => $val * 0.95,
                        'f2' => $val,
                        'f3' => $val * 1.05,
                    ]);
                }
            }
        }
        return redirect('/')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Alternative::findOrFail($id)->delete();
        return redirect('/')->with('success', 'Data berhasil dihapus!');
    }

    public function report()
    {
        $data = $this->getReportData();
        return view('report_spk', $data);
    }

    public function downloadReport()
    {
        $data = $this->getReportData();
        $pdf = Pdf::loadView('report_spk', $data)->setPaper('a4', 'landscape');
        return $pdf->download('Laporan-Fuzzify-TOPSIS.pdf');
    }

    private function getReportData()
    {
        $alternatives = Alternative::with('evaluations')->get();
        $criterias = Criteria::all();
        $evaluations = Evaluation::all();

        $service = new FuzzyTopsisService();
        $results = $service->calculateDetailed($alternatives, $criterias, $evaluations);

        // Pengaturan waktu untuk PDF (Static)
        date_default_timezone_set('Asia/Jakarta');
        $formattedDate = date('d F Y, H:i') . ' WIB';

        return [
            'alternatives' => $alternatives,
            'criterias'    => $criterias,
            'matrix'       => $results['matrix'],
            'distances'    => $results['distances'],
            'scores'       => $results['scores'],
            'print_date'   => $formattedDate
        ];
    }
}
