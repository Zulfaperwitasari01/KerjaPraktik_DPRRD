<?php

namespace App\Http\Controllers\Api;

use App\Models\Disposition;
use App\Models\Archive;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DispositionController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        $dispositions = Disposition::with(['archive', 'user', 'recipient'])
            ->when(!$user->hasRole(['admin', 'pimpinan']), function ($query) use ($user) {
                $query->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->orWhere('recipient_user_id', $user->id);
                });
            })
            ->when(request()->filled('status'), function ($query) {
                $query->where('status', request('status'));
            })
            ->latest()
            ->paginate(min(max((int) request('per_page', 15), 1), 100));

        return response()->json([
            'success' => true,
            'data' => $dispositions
        ]);
    }

    public function options()
    {
        $this->authorize('create', Disposition::class);

        return response()->json([
            'success' => true,
            'data' => [
                'archives' => Archive::orderByDesc('archive_date')
                    ->get(['id', 'archive_number', 'title']),
                'recipients' => User::role('staff')
                    ->orderBy('name')
                    ->get(['id', 'name', 'email'])
            ]
        ]);
    }

    public function getByArchive($archiveId)
    {
        $user = auth()->user();
        $dispositions = Disposition::where('archive_id', $archiveId)
            ->with(['user', 'recipient'])
            ->when(!$user->hasRole(['admin', 'pimpinan']), function ($query) use ($user) {
                $query->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->orWhere('recipient_user_id', $user->id);
                });
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $dispositions
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Disposition::class);

        $validator = Validator::make($request->all(), [
            'archive_id' => 'required|exists:archives,id',
            'recipient_user_id' => 'required|exists:users,id',
            'description' => 'required|string|max:2000',
            'disposition_date' => 'required|date'
        ]);

        $validator->after(function ($validator) use ($request) {
            $recipient = User::find($request->input('recipient_user_id'));

            if ($recipient && !$recipient->hasRole('staff')) {
                $validator->errors()->add(
                    'recipient_user_id',
                    'Penerima disposisi harus memiliki role staff.'
                );
            }
        });

        $validated = $validator->validate();
        $disposition = Disposition::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Disposisi presensi berhasil dibuat',
            'data' => $disposition->load(['archive', 'user', 'recipient'])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $disposition = Disposition::findOrFail($id);

        $this->authorize('update', $disposition);

        abort_unless($disposition->status === 'pending', 409, 'Disposisi yang sudah dikonfirmasi tidak dapat diubah.');

        $validated = $request->validate([
            'description' => 'sometimes|string|max:2000',
            'disposition_date' => 'sometimes|date'
        ]);

        $disposition->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Disposition berhasil diperbarui',
            'data' => $disposition->load(['archive', 'user', 'recipient'])
        ]);
    }

    public function confirmAttendance(Request $request, $id)
    {
        $disposition = Disposition::findOrFail($id);
        $this->authorize('confirmAttendance', $disposition);

        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'minutes' => 'required|file|mimes:pdf,doc,docx|max:10240'
        ]);

        $photoPath = $validated['photo']->store('disposition-attendance', 'private');
        $minutesPath = $validated['minutes']->store('disposition-minutes', 'private');

        if (!$photoPath || !$minutesPath) {
            Storage::disk('private')->delete(array_filter([$photoPath, $minutesPath]));
            return response()->json([
                'success' => false,
                'message' => 'Foto atau file notulensi gagal disimpan.'
            ], 500);
        }

        try {
            DB::transaction(function () use ($disposition, $photoPath, $minutesPath) {
                $lockedDisposition = Disposition::lockForUpdate()->findOrFail($disposition->id);

                abort_unless(
                    (int) $lockedDisposition->recipient_user_id === (int) auth()->id(),
                    403,
                    'Anda bukan penerima disposisi ini.'
                );
                abort_unless(
                    $lockedDisposition->status === 'pending',
                    409,
                    'Kehadiran pada disposisi ini sudah dikonfirmasi.'
                );

                $lockedDisposition->update([
                    'status' => 'hadir',
                    'attendance_photo_path' => $photoPath,
                    'minutes_path' => $minutesPath,
                    'attended_at' => now()
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('private')->delete([$photoPath, $minutesPath]);
            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil dikonfirmasi.',
            'data' => $disposition->fresh()->load(['archive', 'user', 'recipient'])
        ]);
    }

    public function attendancePhoto($id)
    {
        $disposition = Disposition::findOrFail($id);
        $this->authorize('view', $disposition);

        abort_unless(
            $disposition->attendance_photo_path
                && Storage::disk('private')->exists($disposition->attendance_photo_path),
            404,
            'Foto bukti kehadiran tidak ditemukan.'
        );

        return response()->file(
            Storage::disk('private')->path($disposition->attendance_photo_path)
        );
    }

    public function minutesFile($id)
    {
        $disposition = Disposition::findOrFail($id);
        $this->authorize('view', $disposition);

        abort_unless(
            $disposition->minutes_path
                && Storage::disk('private')->exists($disposition->minutes_path),
            404,
            'File notulensi tidak ditemukan.'
        );

        return response()->download(
            Storage::disk('private')->path($disposition->minutes_path)
        );
    }

    public function destroy($id)
    {
        $disposition = Disposition::findOrFail($id);

        $this->authorize('delete', $disposition);

        Storage::disk('private')->delete(array_filter([
            $disposition->attendance_photo_path,
            $disposition->minutes_path,
        ]));

        $disposition->delete();

        return response()->json([
            'success' => true,
            'message' => 'Disposition berhasil dihapus'
        ]);
    }
}
