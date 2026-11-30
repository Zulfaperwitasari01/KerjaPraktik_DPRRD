<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\Archive;
use App\Models\Category;
use App\Models\User;
use App\Services\DprdHierarchyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LetterController extends Controller
{
    /**
     * Daftar Semua Surat
     */
    public function index(Request $request)
    {
        $query = Letter::with(['approvals', 'user', 'archive']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('division')) {
            $query->where('division', $request->division);
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type', $request->letter_type);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('letter_number', 'like', "%{$keyword}%")
                    ->orWhere('title', 'like', "%{$keyword}%")
                    ->orWhere('recipient', 'like', "%{$keyword}%")
                    ->orWhere('division', 'like', "%{$keyword}%");
            });
        }

        $letters = $query->latest()->paginate(min(max((int) $request->get('per_page', 15), 1), 100));

        return response()->json([
            'success' => true,
            'data' => $letters
        ]);
    }

    /**
     * Dapatkan Opsi & Metadata DPRD Kota Yogyakarta
     */
    public function options()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'divisions' => DprdHierarchyService::getDivisions(),
                'profile' => DprdHierarchyService::getDprdProfile(),
                'templates' => DprdHierarchyService::getTemplates(),
                'users' => User::orderBy('name')->get(['id', 'name', 'email', 'division'])
            ]
        ]);
    }

    /**
     * Dapatkan Surat-surat yang Memerlukan ACC / Pengesahan oleh User yang sedang Login
     */
    public function pendingAcc(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $lettersWaiting = Letter::with(['approvals', 'user'])
            ->where('status', 'menunggu_acc')
            ->latest()
            ->get();

        $myPendingLetters = [];

        foreach ($lettersWaiting as $letter) {
            $currentApproval = $letter->approvals->where('step_order', $letter->current_step)->first();
            if (!$currentApproval || $currentApproval->status !== 'pending') {
                continue;
            }

            $isMyTurn = false;

            if ($user->hasRole('admin')) {
                // Administrator memiliki otoritas pengawasan pada seluruh antrean ACC
                $isMyTurn = true;
            } elseif ($currentApproval->user_id) {
                // Spesifik ditugaskan ke user ID pimpinan/pejabat ini
                $isMyTurn = ((int) $currentApproval->user_id === (int) $user->id);
            } else {
                // Jika naskah lama belum memiliki user_id spesifik pada approval step
                $isMyTurn = false;
            }

            if ($isMyTurn) {
                $myPendingLetters[] = [
                    'id' => $letter->id,
                    'letter_number' => $letter->letter_number,
                    'title' => $letter->title,
                    'division' => $letter->division,
                    'urgency' => $letter->urgency,
                    'letter_date' => $letter->letter_date,
                    'current_step' => $letter->current_step,
                    'total_steps' => $letter->total_steps,
                    'step_title' => $currentApproval->approver_title,
                    'role_type' => $currentApproval->role_type,
                    'creator_name' => $letter->user ? $letter->user->name : '-'
                ];
            }
        }

        return response()->json([
            'success' => true,
            'count' => count($myPendingLetters),
            'total_system_pending' => $lettersWaiting->count(),
            'data' => $myPendingLetters
        ]);
    }

    /**
     * Dapatkan Progres & Status Surat yang Diajukan oleh Pengguna (Pemohon / Konseptor)
     */
    public function myTracking(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $myLetters = Letter::with(['approvals', 'archive'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $rejected = [];
        $inProgress = [];
        $approved = [];

        foreach ($myLetters as $letter) {
            $currentApproval = $letter->approvals->where('step_order', $letter->current_step)->first();
            $lastApproved = $letter->approvals->where('status', 'approved')->sortByDesc('step_order')->first();

            $totalSteps = max((int) $letter->total_steps, 1);
            $approvedStepsCount = $letter->approvals->where('status', 'approved')->count();
            $progressPercent = min(100, (int) round(($approvedStepsCount / $totalSteps) * 100));

            $itemData = [
                'id' => $letter->id,
                'letter_number' => $letter->letter_number,
                'title' => $letter->title,
                'division' => $letter->division,
                'letter_date' => $letter->letter_date,
                'urgency' => $letter->urgency,
                'status' => $letter->status,
                'current_step' => $letter->current_step,
                'total_steps' => $letter->total_steps,
                'progress_percent' => $progressPercent,
                'current_approver_title' => $currentApproval ? $currentApproval->approver_title : '-',
                'current_approver_name' => $currentApproval ? $currentApproval->approver_name : '-',
                'last_approved_title' => $lastApproved ? $lastApproved->approver_title : null,
                'last_approved_name' => $lastApproved ? $lastApproved->approver_name : null,
                'last_approved_at' => $lastApproved && $lastApproved->action_date ? date('d/m/Y H:i', strtotime($lastApproved->action_date)) : null,
                'rejection_notes' => $letter->rejection_notes,
                'approved_at' => $letter->approved_at ? date('d/m/Y H:i', strtotime($letter->approved_at)) : null,
                'is_archived' => !empty($letter->archive_id)
            ];

            if ($letter->status === 'ditolak') {
                $rejected[] = $itemData;
            } elseif ($letter->status === 'menunggu_acc') {
                $inProgress[] = $itemData;
            } elseif ($letter->status === 'disetujui' || $letter->status === 'diarsipkan') {
                $approved[] = $itemData;
            }
        }

        return response()->json([
            'success' => true,
            'summary' => [
                'total_submitted' => $myLetters->count(),
                'in_progress_count' => count($inProgress),
                'approved_count' => count($approved),
                'rejected_count' => count($rejected)
            ],
            'data' => [
                'rejected' => $rejected,
                'in_progress' => $inProgress,
                'approved' => $approved
            ]
        ]);
    }

    /**
     * Ambil Alur ACC Otomatis Berdasarkan Divisi
     */
    public function getHierarchy(string $division)
    {
        $decodedDivision = urldecode($division);
        $hierarchy = DprdHierarchyService::getApprovalHierarchy($decodedDivision);

        return response()->json([
            'success' => true,
            'division' => $decodedDivision,
            'hierarchy' => $hierarchy
        ]);
    }

    /**
     * Simpan Surat Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'letter_type' => 'required|string|max:50',
            'division' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'urgency' => 'nullable|string|max:50',
            'attachment' => 'nullable|string|max:100',
            'recipient' => 'required|string',
            'recipient_address' => 'nullable|string',
            'opening' => 'nullable|string',
            'content' => 'required|string',
            'closing' => 'nullable|string',
            'tembusan' => 'nullable|string',
            'signatory_title' => 'nullable|string|max:255',
            'signatory_name' => 'nullable|string|max:255',
            'signatory_nip' => 'nullable|string|max:100',
            'classification_code' => 'nullable|string|max:50',
            'letter_number' => 'nullable|string|max:100',
            'kop_type' => 'nullable|in:default,dprd_dewan,custom',
            'kop_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // max 5MB
            'status' => 'nullable|in:draft,menunggu_acc',
            'approvals' => 'nullable|array'
        ]);

        DB::beginTransaction();
        try {
            // Upload custom kop image if provided
            $kopImagePath = null;
            if ($request->hasFile('kop_file')) {
                $file = $request->file('kop_file');
                $uploadDir = public_path('uploads/kop_surat');
                if (!File::isDirectory($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true, true);
                }
                $filename = 'kop_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $kopImagePath = 'uploads/kop_surat/' . $filename;
                $validated['kop_type'] = 'custom';
            }

            // Auto-generate official letter number if not given
            $letterNumber = $validated['letter_number'] ?? null;
            if (empty($letterNumber)) {
                $letterNumber = DprdHierarchyService::generateLetterNumber(
                    $validated['classification_code'] ?? '005',
                    $validated['division'],
                    $validated['signatory_title'] ?? null
                );
            }

            // Default approval hierarchy based on division
            $defaultHierarchy = DprdHierarchyService::getApprovalHierarchy($validated['division']);
            $approvalsData = $request->input('approvals', $defaultHierarchy);
            if (!is_array($approvalsData) || empty($approvalsData)) {
                $approvalsData = $defaultHierarchy;
            }

            $user = auth()->user();

            $letter = Letter::create([
                'letter_number' => $letterNumber,
                'classification_code' => $validated['classification_code'] ?? '005',
                'letter_type' => $validated['letter_type'],
                'title' => $validated['title'],
                'letter_date' => $validated['letter_date'],
                'urgency' => $validated['urgency'] ?? 'Biasa',
                'attachment' => $validated['attachment'] ?? '-',
                'recipient' => $validated['recipient'],
                'recipient_address' => $validated['recipient_address'] ?? 'di Tempat',
                'division' => $validated['division'],
                'signatory_title' => $validated['signatory_title'] ?? 'Sekretaris DPRD Kota Yogyakarta',
                'signatory_name' => $validated['signatory_name'] ?? 'Antonius Bambang Agung Adrijanto, S.I.',
                'signatory_nip' => $validated['signatory_nip'] ?? '19700815 199603 1 004',
                'opening' => $validated['opening'] ?? null,
                'content' => $validated['content'],
                'closing' => $validated['closing'] ?? null,
                'tembusan' => $validated['tembusan'] ?? null,
                'kop_type' => $validated['kop_type'] ?? 'default',
                'kop_image_path' => $kopImagePath,
                'status' => $validated['status'] ?? 'menunggu_acc',
                'current_step' => 2, // Step 1 is the creator, so current pending step is 2
                'total_steps' => count($approvalsData),
                'user_id' => $user->id
            ]);

            // Save approvals
            foreach ($approvalsData as $index => $step) {
                $stepOrder = (int) ($step['step_order'] ?? ($index + 1));
                $isCreatorStep = ($stepOrder === 1);
                $matchedDefault = collect($defaultHierarchy)->firstWhere('step_order', $stepOrder);
                $targetUserId = $isCreatorStep ? $user->id : (!empty($step['user_id']) ? $step['user_id'] : ($matchedDefault['user_id'] ?? null));

                LetterApproval::create([
                    'letter_id' => $letter->id,
                    'step_order' => $stepOrder,
                    'role_type' => $step['role_type'] ?? ($isCreatorStep ? 'konseptor' : ($matchedDefault['role_type'] ?? 'verifikator')),
                    'approver_title' => $step['approver_title'] ?? ($matchedDefault['approver_title'] ?? 'Pejabat Verifikator'),
                    'approver_name' => $isCreatorStep ? $user->name : ($step['approver_name'] ?? ($matchedDefault['approver_name'] ?? 'Pejabat DPRD')),
                    'approver_nip' => $step['approver_nip'] ?? ($matchedDefault['approver_nip'] ?? null),
                    'user_id' => $targetUserId,
                    'status' => $isCreatorStep ? 'approved' : 'pending',
                    'action_date' => $isCreatorStep ? now() : null,
                    'notes' => $isCreatorStep ? 'Konsep surat diajukan untuk proses ACC/Paraf.' : null,
                    'digital_signature' => $isCreatorStep ? strtoupper(hash('crc32b', $letter->id . $user->id . time())) : null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Surat berhasil dibuat dan diteruskan ke alur ACC divisi ' . $letter->division,
                'data' => $letter->load(['approvals', 'user'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat surat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan Detail Surat & Alur ACC
     */
    public function show($id)
    {
        $letter = Letter::with(['approvals', 'user', 'archive'])->findOrFail($id);
        $user = auth()->user();

        // Cek izin ACC user saat ini (harus strictly berurutan sesuai step yang sedang aktif)
        $canApprove = false;
        $currentApproval = $letter->approvals->where('step_order', $letter->current_step)->first();

        if ($currentApproval && $currentApproval->status === 'pending' && $letter->status === 'menunggu_acc') {
            if ($user->hasRole('admin')) {
                $canApprove = true;
            } elseif ($currentApproval->user_id && (int) $currentApproval->user_id === (int) $user->id) {
                // HANYA pejabat yang ditugaskan pada tahap AKTIF ini yang dapat ACC
                $canApprove = true;
            }
        }

        $canEdit = ($user->hasRole('admin') || $letter->user_id === $user->id) && in_array($letter->status, ['draft', 'ditolak']);
        $canArchive = ($letter->status === 'disetujui' && empty($letter->archive_id));
        $canDelete = $user->hasRole('admin') || ($letter->user_id === $user->id && $letter->status === 'draft');

        return response()->json([
            'success' => true,
            'data' => $letter,
            'permissions' => [
                'can_approve' => $canApprove,
                'can_edit' => $canEdit,
                'can_archive' => $canArchive,
                'can_delete' => $canDelete
            ]
        ]);
    }

    /**
     * Update Surat
     */
    public function update(Request $request, $id)
    {
        $letter = Letter::findOrFail($id);
        $user = auth()->user();

        if (!$user->hasRole('admin') && $letter->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berwenang mengedit surat ini.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'letter_type' => 'sometimes|string|max:50',
            'division' => 'sometimes|string|max:255',
            'letter_date' => 'sometimes|date',
            'urgency' => 'nullable|string|max:50',
            'attachment' => 'nullable|string|max:100',
            'recipient' => 'sometimes|string',
            'recipient_address' => 'nullable|string',
            'opening' => 'nullable|string',
            'content' => 'sometimes|string',
            'closing' => 'nullable|string',
            'tembusan' => 'nullable|string',
            'signatory_title' => 'nullable|string|max:255',
            'signatory_name' => 'nullable|string|max:255',
            'signatory_nip' => 'nullable|string|max:100',
            'classification_code' => 'nullable|string|max:50',
            'letter_number' => 'nullable|string|max:100',
            'kop_type' => 'nullable|in:default,dprd_dewan,custom',
            'kop_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        if ($request->hasFile('kop_file')) {
            $file = $request->file('kop_file');
            $uploadDir = public_path('uploads/kop_surat');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }
            $filename = 'kop_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['kop_image_path'] = 'uploads/kop_surat/' . $filename;
            $validated['kop_type'] = 'custom';
        }

        // Jika sebelumnya ditolak dan diedit, kembalikan status ke menunggu_acc
        if ($letter->status === 'ditolak') {
            $validated['status'] = 'menunggu_acc';
            $validated['rejection_notes'] = null;
            // Reset status approval step yang sebelumnya rejected
            LetterApproval::where('letter_id', $letter->id)
                ->where('status', 'rejected')
                ->update(['status' => 'pending']);
        }

        $letter->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil diperbarui.',
            'data' => $letter->load('approvals')
        ]);
    }

    /**
     * Hapus Surat
     */
    public function destroy($id)
    {
        $letter = Letter::findOrFail($id);
        $user = auth()->user();

        if (!$user->hasRole('admin') && $letter->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berwenang menghapus surat ini.'
            ], 403);
        }

        $letter->delete();

        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil dihapus.'
        ]);
    }

    /**
     * Berikan ACC / Paraf pada Step yang Aktif
     */
    public function approve(Request $request, $id)
    {
        $letter = Letter::with('approvals')->findOrFail($id);
        $user = auth()->user();

        $currentApproval = $letter->approvals->where('step_order', $letter->current_step)->first();

        if (!$currentApproval || $currentApproval->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrean ACC yang menunggu persetujuan pada surat ini.'
            ], 400);
        }

        // Verifikasi wewenang berurutan: HANYA Admin atau Pejabat yang ditugaskan pada tahap AKTIF ini
        $isAuthorized = false;
        if ($user->hasRole('admin')) {
            $isAuthorized = true;
        } elseif ($currentApproval->user_id && (int) $currentApproval->user_id === (int) $user->id) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => "Persetujuan (ACC) naskah dinas harus berurutan sesuai alur hierarki. Saat ini adalah giliran wewenang {$currentApproval->approver_title} ({$currentApproval->approver_name}). Anda tidak dapat memproses sebelum giliran tahapan Anda tiba."
            ], 403);
        }

        $notes = $request->input('notes', 'Telah diperiksa dan disetujui (ACC).');
        $hashSignature = strtoupper(hash('sha256', $letter->id . $user->id . time() . 'ACC_DPRD_JOGJA'));
        $stampCode = 'PARAF-DPRD-' . substr($hashSignature, 0, 10);

        $currentApproval->update([
            'status' => 'approved',
            'action_date' => now(),
            'notes' => $notes,
            'digital_signature' => $stampCode,
            'user_id' => $user->id,
            'approver_name' => $user->hasRole(['admin', 'pimpinan']) ? ($currentApproval->approver_name . " (diwakili {$user->name})") : $user->name
        ]);

        // Cek apakah ini step terakhir
        $nextStep = $letter->approvals->where('step_order', '>', $letter->current_step)
            ->where('status', 'pending')
            ->sortBy('step_order')
            ->first();

        if ($nextStep) {
            $letter->update([
                'current_step' => $nextStep->step_order,
                'status' => 'menunggu_acc'
            ]);
            $msg = "ACC Tahap {$currentApproval->step_order} ({$currentApproval->approver_title}) berhasil. Surat diteruskan ke tahap berikutnya: {$nextStep->approver_title}.";
        } else {
            // Semua tahapan telah ACC
            $letter->update([
                'status' => 'disetujui',
                'approved_at' => now()
            ]);
            $msg = "Seluruh tahapan ACC selesai! Surat telah resmi Disetujui dan siap diterbitkan / diarsipkan.";
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
            'data' => $letter->fresh(['approvals', 'user'])
        ]);
    }

    /**
     * Minta Revisi / Tolak Surat pada Tahapan Tertentu
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|max:1000'
        ]);

        $letter = Letter::with('approvals')->findOrFail($id);
        $user = auth()->user();

        $currentApproval = $letter->approvals->where('step_order', $letter->current_step)->first();

        if (!$currentApproval || $currentApproval->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrean ACC yang menunggu pada surat ini.'
            ], 400);
        }

        // Verifikasi wewenang berurutan untuk penolakan / permintaan revisi
        $isAuthorized = false;
        if ($user->hasRole('admin')) {
            $isAuthorized = true;
        } elseif ($currentApproval->user_id && (int) $currentApproval->user_id === (int) $user->id) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => "Permintaan revisi atau penolakan harus dilakukan oleh pejabat yang sedang berwenang pada tahapan ini ({$currentApproval->approver_title})."
            ], 403);
        }

        $reason = $request->input('notes');

        $currentApproval->update([
            'status' => 'rejected',
            'action_date' => now(),
            'notes' => $reason,
            'user_id' => $user->id
        ]);

        $letter->update([
            'status' => 'ditolak',
            'rejection_notes' => "Ditolak pada tahap {$currentApproval->approver_title} oleh {$user->name}. Catatan: {$reason}"
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surat ditolak dan dikembalikan ke pembuat dengan catatan perbaikan.',
            'data' => $letter->fresh(['approvals', 'user'])
        ]);
    }

    /**
     * Konversi Surat yang Sudah Disetujui ke Modul Arsip Resmi (One-Click Archive)
     */
    public function archive($id)
    {
        $letter = Letter::with('approvals')->findOrFail($id);

        if ($letter->status !== 'disetujui') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya surat dengan status "Disetujui" yang dapat diarsipkan.'
            ], 400);
        }

        if (!empty($letter->archive_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Surat ini sudah diarsipkan sebelumnya.'
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Dapatkan atau buat Kategori Surat Keluar
            $category = Category::firstOrCreate(
                ['name' => 'Surat Keluar'],
                ['description' => 'Dokumen surat keluar resmi Sekretariat DPRD Kota Yogyakarta']
            );

            // Simpan snapshot dokumen naskah dinas dalam format HTML statis atau PDF untuk file arsip
            $archiveDir = storage_path('app/private/archives');
            if (!File::isDirectory($archiveDir)) {
                File::makeDirectory($archiveDir, 0755, true, true);
            }

            $sanitizedNum = Str::slug($letter->letter_number, '_');
            $htmlFileName = "surat_{$letter->id}_{$sanitizedNum}.html";
            $archiveFilePath = "archives/{$htmlFileName}";

            // Render view surat naskah dinas
            $renderedHtml = view('letters.print_content', ['letter' => $letter])->render();
            File::put("{$archiveDir}/{$htmlFileName}", $renderedHtml);

            // Buat record arsip resmi
            $archive = Archive::create([
                'archive_number' => $letter->letter_number,
                'title' => $letter->title,
                'description' => "Surat Resmi [{$letter->letter_type}] ditujukan kepada: {$letter->recipient}. Diterbitkan melalui modul Pembuat Surat DPRD Kota Yogyakarta.",
                'category_id' => $category->id,
                'division' => $letter->division,
                'status' => 'aktif',
                'archive_date' => $letter->letter_date,
                'file_path' => $archiveFilePath,
                'user_id' => auth()->id()
            ]);

            $letter->update([
                'archive_id' => $archive->id,
                'status' => 'diarsipkan'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Surat berhasil didaftarkan ke Sistem Arsip Digital NARASI sebagai Surat Keluar Aktif.',
                'data' => [
                    'letter' => $letter->fresh(),
                    'archive' => $archive
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengarsipkan surat: ' . $e->getMessage()
            ], 500);
        }
    }
}
