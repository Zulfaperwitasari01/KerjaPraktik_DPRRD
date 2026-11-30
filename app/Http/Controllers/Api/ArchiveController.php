<?php

namespace App\Http\Controllers\Api;

use App\Models\Archive;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ArchiveController extends Controller
{
    /**
     * Get all archives
     */
    public function index()
    {
        $this->syncArchiveStatus();

        $query = Archive::with(['category', 'user', 'dispositions']);

        if (request()->filled('division')) {
            $query->where('division', request('division'));
        }

        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }

        if (request()->filled('q')) {
            $keyword = request('q');
            $query->where(function ($search) use ($keyword) {
                $search->where('archive_number', 'like', "%{$keyword}%")
                    ->orWhere('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('division', 'like', "%{$keyword}%")
                    ->orWhereHas('category', function ($category) use ($keyword) {
                        $category->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $archives = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $archives
        ]);
    }

    /**
     * Get single archive
     */
    public function show($id)
    {
        $this->syncArchiveStatus();

        $archive = Archive::with(['category', 'user', 'dispositions', 'histories'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $archive
        ]);
    }

    /**
     * Store archive with file upload
     */
    public function store(Request $request)
    {
        $this->authorize('create', Archive::class);

        $validated = $request->validate([
            'archive_number' => 'required|string|unique:archives',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'division' => 'required|string|max:255',
            'status' => 'nullable|string|in:aktif,tidak aktif',
            'archive_date' => 'required|date',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,zip,jpg,jpeg,png|max:10240' // 10MB
        ]);

        try {
            // Upload file
            $file = $request->file('file');
            $fileName = $this->generateFileName($file);
            $filePath = $file->storeAs('archives', $fileName, 'private');

            // Hitung status otomatis berdasarkan tanggal arsip (lebih dari 2 tahun = tidak aktif)
            $archiveDate = \Carbon\Carbon::parse($validated['archive_date']);
            $isOlderThan2Years = $archiveDate->lte(now()->subYears(2));
            $computedStatus = $isOlderThan2Years ? 'tidak aktif' : ($validated['status'] ?? 'aktif');

            // Create archive record
            $archive = Archive::create([
                'archive_number' => $validated['archive_number'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'division' => $validated['division'],
                'status' => $computedStatus,
                'archive_date' => $validated['archive_date'],
                'file_path' => $filePath,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Archive berhasil dibuat',
                'data' => $archive->load(['category', 'user'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat archive: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update archive
     */
    public function update(Request $request, $id)
    {
        $archive = Archive::findOrFail($id);

        $this->authorize('update', $archive);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|exists:categories,id',
            'archive_date' => 'sometimes|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip,jpg,jpeg,png|max:10240',
            'status' => 'sometimes|in:aktif,tidak aktif'
        ]);

        try {
            // Handle file update
            if ($request->hasFile('file')) {
                // Delete old file
                if ($archive->file_path && Storage::disk('private')->exists($archive->file_path)) {
                    Storage::disk('private')->delete($archive->file_path);
                }

                // Upload new file
                $file = $request->file('file');
                $fileName = $this->generateFileName($file);
                $filePath = $file->storeAs('archives', $fileName, 'private');
                $validated['file_path'] = $filePath;
            }

            $archive->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Archive berhasil diperbarui',
                'data' => $archive->load(['category', 'user'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui archive: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete archive
     */
    public function destroy($id)
    {
        try {
            $archive = Archive::findOrFail($id);

            $this->authorize('delete', $archive);

            // Delete file
            if ($archive->file_path && Storage::disk('private')->exists($archive->file_path)) {
                Storage::disk('private')->delete($archive->file_path);
            }

            $archive->delete();

            return response()->json([
                'success' => true,
                'message' => 'Archive berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus archive: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download file
     */
    public function download($id)
    {
        $archive = Archive::findOrFail($id);

        if (!$archive->file_path || !Storage::disk('private')->exists($archive->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan'
            ], 404);
        }

        return Storage::disk('private')->download($archive->file_path);
    }

    /**
     * Get archives by category
     */
    public function getByCategory($categoryId)
    {
        $archives = Archive::where('category_id', $categoryId)
            ->with(['user', 'dispositions'])
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $archives
        ]);
    }

    /**
     * Search archives
     */
    public function search(Request $request)
    {
        $query = $request->query('q', '');

        $archives = Archive::where('title', 'like', "%{$query}%")
            ->orWhere('archive_number', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with(['category', 'user'])
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $archives
        ]);
    }

    /**
     * Generate unique file name
     */
    private function generateFileName($file)
    {
        $extension = $file->getClientOriginalExtension();
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = Str::slug($name);
        return $name . '_' . time() . '_' . Str::random(6) . '.' . $extension;
    }

    public function preview($id)
    {
        $archive = Archive::findOrFail($id);

        if (
            !$archive->file_path ||
            !Storage::disk('private')->exists($archive->file_path)
        ) {
            abort(404);
        }

        $path = Storage::disk('private')->path(
            $archive->file_path
        );

        return response()->file($path);
    }

    /**
     * Auto-update archive status to inactive after 2 years from archive date.
     */
    protected function syncArchiveStatus(): void
    {
        Archive::where('status', 'aktif')
            ->where(function ($query) {
                $query->where('archive_date', '<=', now()->subYears(2))
                      ->orWhere('created_at', '<=', now()->subYears(2));
            })
            ->update(['status' => 'tidak aktif']);
    }
}
