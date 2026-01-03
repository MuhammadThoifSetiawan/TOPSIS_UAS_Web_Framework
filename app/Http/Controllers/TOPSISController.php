<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\AlternativeValue;
use App\Models\UserInput;
use App\Models\Result;

class TOPSISController extends Controller
{
    public function showForm()
    {
        $criteria = Criteria::orderBy('id')->get();
        $alternatives = Alternative::orderBy('id')->get();

        return view('user.form', compact('criteria','alternatives'));
    }


    public function process(Request $req)
    {
        // VALIDASI
        $req->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'prodi' => 'required|string',
            'fakultas' => 'required|string',
            'penilaian' => 'required|array'
        ]);

        // SIMPAN IDENTITAS USER
        $userInput = UserInput::create([
            'user_id' => auth()->id() ?? null,
            'nama' => $req->nama,
            'nim' => $req->nim,
            'prodi' => $req->prodi,
            'fakultas' => $req->fakultas,
        ]);

        // KONVERSI KATEGORI → ANGKA (1–5)
        $skala = [
            "Sangat Rendah" => 1,
            "Rendah" => 2,
            "Sedang" => 3,
            "Tinggi" => 4,
            "Sangat Tinggi" => 5
        ];

        $criteria = Criteria::orderBy('id')->get();
        $alts = Alternative::orderBy('id')->get();

        /** ----------------------------------------------------
         * 1. BANGUN MATRKS A (RATING USER TIAP ALT-KRITERIA)
         * ----------------------------------------------------*/
        $A = [];

        foreach ($alts as $alt) {
            foreach ($criteria as $crit) {
                if (!isset($req->penilaian[$alt->id][$crit->id])) {
                        return back()->withErrors(
                            "Alternatif '{$alt->brand} {$alt->model}' pada kriteria '{$crit->name}' belum dipilih!"
                        );
                    }

                    $kategori = intval($req->penilaian[$alt->id][$crit->id]);

                    $A[$alt->id][$crit->id] = $kategori; // langsung 1–5

            }
        }

        /** ----------------------------------------------------
         * 2. NORMALISASI R
         * ----------------------------------------------------*/
        $den = [];

        foreach ($criteria as $crit) {
            $sumSq = 0;

            foreach ($alts as $alt) {
                $sumSq += pow($A[$alt->id][$crit->id], 2);
            }

            $den[$crit->id] = sqrt($sumSq) ?: 1;
        }

        $R = [];

        foreach ($alts as $alt) {
            foreach ($criteria as $crit) {
                $R[$alt->id][$crit->id] = $A[$alt->id][$crit->id] / $den[$crit->id];
            }
        }

        /** ----------------------------------------------------
         * 3. BOBOT DARI ADMIN (NORMALISASI KE TOTAL = 1)
         * ----------------------------------------------------*/
        $W = Criteria::pluck('weight', 'id')->toArray();
        $totalW = array_sum($W);

        foreach ($W as $id => $val) {
            $W[$id] = ($totalW > 0) ? ($val / $totalW) : 0;
        }

        /** ----------------------------------------------------
         * 4. MATRIKS TERBOBOT V
         * ----------------------------------------------------*/
        $V = [];

        foreach ($alts as $alt) {
            foreach ($criteria as $crit) {
                $V[$alt->id][$crit->id] = $R[$alt->id][$crit->id] * $W[$crit->id];
            }
        }

        /** ----------------------------------------------------
         * 5. SOLUSI IDEAL (+) & ANTI IDEAL (-)
         * ----------------------------------------------------*/
        $ideal = [];
        $anti  = [];

        foreach ($criteria as $crit) {
            $vals = [];

            foreach ($alts as $alt) {
                $vals[] = $V[$alt->id][$crit->id];
            }

            if ($crit->type === 'benefit') {
                $ideal[$crit->id] = max($vals);
                $anti[$crit->id]  = min($vals);
            } else {
                $ideal[$crit->id] = min($vals);
                $anti[$crit->id]  = max($vals);
            }
        }

        /** ----------------------------------------------------
         * 6. HITUNG D+ dan D-
         * ----------------------------------------------------*/
        $Dplus  = [];
        $Dminus = [];

        foreach ($alts as $alt) {
            $sumP = 0;
            $sumM = 0;

            foreach ($criteria as $crit) {
                $sumP += pow($V[$alt->id][$crit->id] - $ideal[$crit->id], 2);
                $sumM += pow($V[$alt->id][$crit->id] - $anti[$crit->id], 2);
            }

            $Dplus[$alt->id] = sqrt($sumP);
            $Dminus[$alt->id] = sqrt($sumM);
        }

        /** ----------------------------------------------------
         * 7. NILAI PREFERENSI C*
         * ----------------------------------------------------*/
        $C = [];

        foreach ($alts as $alt) {
            $dp = $Dplus[$alt->id];
            $dm = $Dminus[$alt->id];

            $C[$alt->id] = ($dp + $dm) == 0 ? 0 : ($dm / ($dp + $dm));
        }

        /** ----------------------------------------------------
         * 8. SIMPAN RANK KE DB
         * ----------------------------------------------------*/
        arsort($C);
        $rank = 1;

        foreach ($C as $altId => $cVal) {
            Result::create([
                'user_input_id' => $userInput->id,
                'alternative_id' => $altId,
                'c_value' => $cVal,
                'rank' => $rank
            ]);

            $rank++;
        }

        /** ----------------------------------------------------
         * 9. SIMPAN DATA PROSES KE SESSION (UNTUK ADMIN)
         * ----------------------------------------------------*/
        session()->put("topsis.{$userInput->id}", [
            'A' => $A,
            'R' => $R,
            'V' => $V,
            'ideal' => $ideal,
            'anti' => $anti,
            'Dplus' => $Dplus,
            'Dminus' => $Dminus,
            'C' => $C,
            'W' => $W
        ]);

        return redirect()->route('user.result', $userInput->id);
    }


    public function showResult(UserInput $userInput)
    {
        $results = $userInput->results()
            ->with('alternative')
            ->orderBy('rank')
            ->get();

        return view('user.result', compact('userInput','results'));
    }
}
