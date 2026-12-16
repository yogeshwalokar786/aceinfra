<?php

namespace App\Http\Controllers;

use App\Models\PressClipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminFileManagerController extends Controller
{
    private array $allowedFolders = ['assets/img', 'assets/img/press', 'assets/img/brands', 'assets/video', 'assets/docs'];

    public function index(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.files');
    }

    public function list(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $scanRoots = [
            'img' => public_path('assets/img'),
            'video' => public_path('assets/video'),
            'docs' => public_path('assets/docs'),
        ];

        $files = [];
        $imageExts = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'];
        $videoExts = ['mp4', 'webm', 'mov'];
        $docExts = ['pdf', 'doc', 'docx'];
        $allExts = array_merge($imageExts, $videoExts, $docExts);

        foreach ($scanRoots as $group => $dir) {
            File::ensureDirectoryExists($dir);
            foreach (File::allFiles($dir) as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, $allExts, true)) {
                    continue;
                }
                $rel = 'assets/' . $group . '/' . str_replace('\\', '/', $file->getRelativePathname());
                $type = in_array($ext, $imageExts, true) ? 'image' : (in_array($ext, $videoExts, true) ? 'video' : 'doc');
                $files[] = [
                    'name' => $file->getFilename(),
                    'path' => $rel,
                    'url' => asset($rel) . '?t=' . $file->getMTime(),
                    'folder' => dirname($rel),
                    'ext' => $ext,
                    'type' => $type,
                    'croppable' => in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true),
                    'size' => $this->formatBytes($file->getSize()),
                    'mtime' => $file->getMTime(),
                ];
            }
        }

        usort($files, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        return response()->json(['files' => $files]);
    }

    public function upload(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,mov,pdf,doc,docx', 'max:51200'],
            'folder' => ['nullable', 'string'],
            'filename' => ['nullable', 'string', 'max:120'],
        ]);

        $uploaded = $request->file('file');
        $saved = $this->storeUploadedFile($uploaded, $request->input('folder'), $request->input('filename'));

        return response()->json(array_merge(['success' => true], $saved));
    }

    public function uploadMultiple(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,mov,pdf,doc,docx', 'max:51200'],
            'folder' => ['nullable', 'string'],
        ]);

        $saved = [];
        foreach ($request->file('files') as $file) {
            $saved[] = $this->storeUploadedFile($file, $request->input('folder'));
        }

        return response()->json([
            'success' => true,
            'count' => count($saved),
            'files' => $saved,
        ]);
    }

    private function storeUploadedFile($uploaded, ?string $requestedFolder = null, ?string $customName = null): array
    {
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'bin');

        if ($requestedFolder && in_array($requestedFolder, $this->allowedFolders, true)) {
            $folder = $requestedFolder;
        } elseif (in_array($ext, ['mp4', 'webm', 'mov'], true)) {
            $folder = 'assets/video';
        } elseif (in_array($ext, ['pdf', 'doc', 'docx'], true)) {
            $folder = 'assets/docs';
        } else {
            $folder = 'assets/img/press';
        }

        $dir = public_path($folder);
        File::ensureDirectoryExists($dir);

        $rawName = pathinfo($customName ?: $uploaded->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = Str::slug($rawName) ?: 'file';
        $finalName = $safeBase . '-' . time() . '-' . Str::random(4) . '.' . $ext;

        $uploaded->move($dir, $finalName);
        $rel = $folder . '/' . $finalName;

        return [
            'path' => $rel,
            'url' => asset($rel) . '?t=' . time(),
            'name' => $finalName,
        ];
    }

    public function crop(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'path' => ['required', 'string'],
            'mode' => ['nullable', 'in:overwrite,copy'],
        ]);

        $rel = ltrim(str_replace('\\', '/', $request->input('path')), '/');
        if (! str_starts_with($rel, 'assets/img/')) {
            return response()->json(['error' => 'Invalid path'], 422);
        }

        $targetFull = public_path($rel);
        $baseReal = realpath(public_path('assets/img'));
        $dirReal = realpath(dirname($targetFull));
        if (! $baseReal || ! $dirReal || ! str_starts_with($dirReal, $baseReal)) {
            return response()->json(['error' => 'Invalid directory'], 422);
        }

        $mode = $request->input('mode', 'copy');
        $uploaded = $request->file('file');

        if ($mode === 'overwrite' && File::exists($targetFull)) {
            $uploaded->move(dirname($targetFull), basename($targetFull));
        } else {
            $base = pathinfo($rel, PATHINFO_FILENAME);
            $dirRel = dirname($rel);
            $newName = Str::slug($base) . '-crop-' . time() . '.webp';
            $rel = $dirRel . '/' . $newName;
            $uploaded->move(public_path($dirRel), $newName);
        }

        return response()->json([
            'success' => true,
            'path' => $rel,
            'url' => asset($rel) . '?t=' . time(),
        ]);
    }

    public function destroy(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $rel = ltrim(str_replace('\\', '/', (string) $request->input('path')), '/');
        if (! str_starts_with($rel, 'assets/img/') && ! str_starts_with($rel, 'assets/video/') && ! str_starts_with($rel, 'assets/docs/')) {
            return response()->json(['error' => 'Invalid path'], 422);
        }

        $full = realpath(public_path($rel));
        $base = realpath(public_path('assets'));
        if (! $full || ! $base || ! str_starts_with($full, $base) || ! File::exists($full)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        File::delete($full);
        PressClipping::where('image', $rel)->update(['image' => 'assets/img/press-placeholder.svg']);

        return response()->json(['success' => true]);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return max(1, (int) round($bytes / 1024)) . ' KB';
    }
}
