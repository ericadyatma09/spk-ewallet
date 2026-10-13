<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ExcelWorkbookReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImportController extends Controller
{
    private const CRITERIA = ['cashback', 'promo', 'kecepatan', 'keamanan', 'top up', 'biaya admin'];
    private const WALLETS = ['DANA', 'OVO', 'GoPay', 'ShopeePay', 'LinkAja'];

    public function index()
    {
        return view('admin.imports.index', ['batches' => DB::table('import_batches')->latest()->limit(20)->get()]);
    }

    public function preview(Request $request, ExcelWorkbookReader $reader)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx', 'max:10240']]);
        $rows = $reader->rows($request->file('file')->getRealPath());
        $this->validateHeaders($rows[0] ?? []);
        $data = array_values(array_filter(array_slice($rows, 1), fn ($row) => count(array_filter($row, fn ($v) => trim((string) $v) !== '')) > 0));
        if (!$data) throw ValidationException::withMessages(['file' => 'Sheet respons tidak memiliki baris data.']);

        $token = (string) Str::uuid();
        $path = $request->file('file')->storeAs('imports/pending', $token.'.xlsx', 'local');
        $fingerprint = hash_file('sha256', Storage::disk('local')->path($path));
        $count = 0; $seen = [];
        foreach ($data as $index => $row) $this->normalizeRow($row, $index + 2);
        foreach ($data as $row) { $hash = $this->rowFingerprint($row); if (!isset($seen[$hash]) && !DB::table('responses')->where('import_fingerprint', $hash)->exists()) $count++; $seen[$hash] = true; }
        $request->session()->put('admin_import_'.$token, ['path' => $path, 'hash' => $fingerprint, 'rows' => count($data), 'filename' => $request->file('file')->getClientOriginalName()]);
        return view('admin.imports.preview', ['token' => $token, 'total' => count($data), 'newRows' => $count, 'duplicates' => count($data)-$count, 'sample' => array_slice($data, 0, 5)]);
    }

    public function confirm(Request $request, ExcelWorkbookReader $reader)
    {
        $request->validate(['token' => ['required', 'uuid']]);
        $key = 'admin_import_'.$request->token;
        $pending = $request->session()->get($key);
        if (!$pending || !Storage::disk('local')->exists($pending['path'])) throw ValidationException::withMessages(['file' => 'Pratinjau sudah kedaluwarsa. Unggah kembali berkas.']);
        $path = Storage::disk('local')->path($pending['path']);
        if (!hash_equals($pending['hash'], hash_file('sha256', $path))) throw ValidationException::withMessages(['file' => 'Berkas pratinjau berubah. Unggah kembali berkas.']);
        $rows = $reader->rows($path); $this->validateHeaders($rows[0] ?? []);
        $data = array_values(array_filter(array_slice($rows, 1), fn ($row) => count(array_filter($row, fn ($v) => trim((string) $v) !== '')) > 0));
        $batchId = DB::transaction(function () use ($request, $data, $pending) {
            if (DB::table('import_batches')->where('file_fingerprint', $pending['hash'])->exists()) throw ValidationException::withMessages(['file' => 'Berkas yang sama sudah pernah diimpor.']);
            $alternatives = DB::table('alternatives')->get()->keyBy(fn ($item) => mb_strtolower(trim($item->name)));
            $criteria = DB::table('criteria')->get()->keyBy(fn ($item) => mb_strtolower(trim($item->name)));
            $alternativeIds = [];
            foreach (self::WALLETS as $wallet) {
                if (!isset($alternatives[mb_strtolower($wallet)])) throw ValidationException::withMessages(['file' => "Alternatif {$wallet} tidak ditemukan di database."]);
                $alternativeIds[] = $alternatives[mb_strtolower($wallet)]->id;
            }
            $criterionIds = [];
            foreach (self::CRITERIA as $i => $needle) {
                $criterion = $criteria->first(fn ($item) => str_contains(mb_strtolower($item->name), $needle));
                if (!$criterion) throw ValidationException::withMessages(['file' => "Kriteria {$needle} tidak ditemukan di database."]);
                $criterionIds[] = $criterion->id;
            }
            $batchId = DB::table('import_batches')->insertGetId(['file_fingerprint'=>$pending['hash'],'original_filename'=>$pending['filename'],'imported_by'=>$request->user()->id,'imported_rows'=>0,'created_at'=>now(),'updated_at'=>now()]);
            $inserted = 0;
            foreach ($data as $index => $row) {
                $item = $this->normalizeRow($row, $index + 2);
                $fingerprint = $this->rowFingerprint($row);
                if (DB::table('responses')->where('import_fingerprint',$fingerprint)->exists()) continue;
                $responseId = DB::table('responses')->insertGetId([
                    'user_id'=>null,'status'=>'completed','created_at'=>$item['timestamp'],'completed_at'=>$item['timestamp'],'updated_at'=>$item['timestamp'],
                    'source'=>'google_forms','is_test'=>0,'gender'=>$item['gender'],'age'=>$item['age'],'occupation'=>$item['occupation'],
                    'preferred_wallet'=>$item['preferred'],'selection_reason'=>$item['reason'],'chosen_best_wallet'=>$item['best'],
                    'submitted_at'=>$item['timestamp'],'import_fingerprint'=>$fingerprint,'import_batch_id'=>$batchId,
                ]);
                $ratingRows=[]; $importanceRows=[];
                foreach (self::CRITERIA as $ci=>$criterion) $importanceRows[]=['response_id'=>$responseId,'criterion_id'=>$criterionIds[$ci],'value'=>$item['importance'][$ci]];
                foreach (self::WALLETS as $ai=>$wallet) foreach (self::CRITERIA as $ci=>$criterion) $ratingRows[]=['response_id'=>$responseId,'alternative_id'=>$alternativeIds[$ai],'criterion_id'=>$criterionIds[$ci],'value'=>$item['ratings'][$ci][$ai]];
                DB::table('criterion_importances')->insert($importanceRows); DB::table('ratings')->insert($ratingRows); $inserted++;
            }
            DB::table('import_batches')->where('id',$batchId)->update(['imported_rows'=>$inserted,'updated_at'=>now()]);
            return $batchId;
        }, 3);
        Storage::disk('local')->delete($pending['path']); $request->session()->forget($key);
        return redirect()->route('admin.imports.index')->with('success', "Import selesai. Batch {$batchId}; baris baru ditambahkan: ".DB::table('responses')->where('import_batch_id',$batchId)->count());
    }

    private function validateHeaders(array $headers): void
    {
        $headers = array_map(fn ($h) => mb_strtolower(trim((string) $h)), $headers);
        if (count($headers) !== 43 || !str_contains($headers[0] ?? '', 'timestamp') || !str_contains($headers[1] ?? '', 'jenis kelamin') || !str_contains($headers[2] ?? '', 'usia') || !str_contains($headers[3] ?? '', 'pekerjaan') || !str_contains($headers[4] ?? '', 'paling sering digunakan') || !str_contains($headers[41] ?? '', 'alasan utama') || !str_contains($headers[42] ?? '', 'terbaik saat ini')) throw ValidationException::withMessages(['file'=>'Header tidak sesuai format workbook Google Forms yang didukung (43 kolom).']);
        foreach (self::CRITERIA as $i=>$name) if (!str_contains($headers[5+$i] ?? '', $name)) throw ValidationException::withMessages(['file'=>'Urutan header bobot kriteria tidak sesuai format workbook.']);
        $ratingCriteria = ['cashback', 'promo', 'kecepatan', 'keamanan', 'top up', 'biaya admin'];
        foreach ($ratingCriteria as $criterionIndex => $criterionName) {
            foreach (self::WALLETS as $walletIndex => $wallet) {
                $header = $headers[11 + $criterionIndex * 5 + $walletIndex] ?? '';
                if (!str_contains($header, $criterionName) || !str_contains($header, '['.mb_strtolower($wallet).']')) {
                    throw ValidationException::withMessages(['file' => 'Urutan header 30 penilaian alternatif tidak sesuai workbook yang didukung.']);
                }
            }
        }
    }

    private function normalizeRow(array $row, int $line): array
    {
        $row = array_pad($row, 43, '');
        $number = fn ($value) => is_numeric($value) ? (float)$value : null;
        $timestamp = $row[0] ?? '';
        if (is_numeric($timestamp)) $timestamp = \Carbon\Carbon::createFromTimestamp((int)(($timestamp - 25569) * 86400))->format('Y-m-d H:i:s');
        else { try { $timestamp = \Carbon\Carbon::parse($timestamp)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { $timestamp = null; } }
        if (!$timestamp || trim((string)$row[1])==='' || trim((string)$row[2])==='' || trim((string)$row[3])==='') throw ValidationException::withMessages(['file'=>"Data wajib kosong atau waktu tidak valid pada baris {$line}."]);
        // Google Forms stores checkbox answers as one comma-separated cell.
        // Validate each choice, but keep the original cell text for storage.
        $preferredRaw = (string) ($row[4] ?? '');
        $preferredChoices = array_map('trim', explode(',', $preferredRaw));
        $bestRaw = (string) ($row[42] ?? '');
        if ($preferredRaw === '' || count(array_filter($preferredChoices, fn ($choice) => $choice === '' || !in_array($choice, self::WALLETS, true))) > 0 || !in_array(trim($bestRaw), self::WALLETS, true)) {
            throw ValidationException::withMessages(['file'=>"E-wallet pilihan tidak dikenal pada baris {$line}."]);
        }
        $importance=[]; for($i=0;$i<6;$i++){ $v=$number($row[5+$i]??null); if($v===null||$v<1||$v>5||floor($v)!==$v) throw ValidationException::withMessages(['file'=>"Bobot kriteria harus 1–5 pada baris {$line}."]); $importance[]=(int)$v; }
        $ratings=[]; for($c=0;$c<6;$c++){ $ratings[$c]=[]; for($a=0;$a<5;$a++){ $v=$number($row[11+$c*5+$a]??null); if($v===null||$v<1||$v>5||floor($v)!==$v) throw ValidationException::withMessages(['file'=>"Nilai penilaian harus 1–5 pada baris {$line}."]); $ratings[$c][]=(int)$v; }}
        return ['timestamp'=>$timestamp,'gender'=>trim((string)$row[1]),'age'=>trim((string)$row[2]),'occupation'=>trim((string)$row[3]),'preferred'=>$preferredRaw,'importance'=>$importance,'ratings'=>$ratings,'reason'=>trim((string)$row[41]),'best'=>$bestRaw];
    }

    private function rowFingerprint(array $row): string
    {
        return hash('sha256', json_encode(array_map(fn ($v)=>(string)$v, array_slice(array_pad($row,43,''),0,43)), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
    }
}
