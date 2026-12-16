<?php

namespace App\Http\Controllers;

use App\Models\PressClipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminFileManagerController extends Controller
{
    private array $allowedFolders = ['assets/img', 'assets/img/press', 'assets/img/brands'];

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

        $baseDir = public_path('assets/img');
        File::ensureDirectoryExists($baseDir);
        File::ensureDirectoryExists(public_path('assets/img/press'));

        $files = [];
        $exts = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'];

        foreach (File::allFiles($baseDir) as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, $exts, true)) {
                continue;
            }
            $rel = 'assets/img/' . str_replace('\\', '/', $file->getRelativePathname());
            $folder = dirname($rel);
            $files[] = [
                'name' => $file->getFilename(),
                'path' => $rel,
                'url' => asset($rel) . '?t=' . $file->getMTime(),
                'folder' => $folder,
                'ext' => $ext,
                'size' => $this->formatBytes($file->getSize()),
                'mtime' => $file->getMTime(),
            ];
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
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif', 'max:8192'],
            'folder' => ['nullable', 'string'],
            'filename' => ['nullable', 'string', 'max:120'],
        ]);

        $folder = $request->input('folder', 'assets/img/press');
        if (! in_array($folder, $this->allowedFolders, true)) {
            $folder = 'assets/img/press';
        }

        $dir = public_path($folder);
        File::ensureDirectoryExists($dir);

        $uploaded = $request->file('file');
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'webp');
        $rawName = pathinfo($request->input('filename') ?: $uploaded->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = Str::slug($rawName) ?: 'image';
        $finalName = $safeBase . '-' . time() . '.' . $ext;

        $uploaded->move($dir, $finalName);
        $rel = $folder . '/' . $finalName;

        return response()->json([
            'success' => true,
            'path' => $rel,
            'url' => asset($rel) . '?t=' . time(),
            'name' => $finalName,
        ]);
    }

    public function crop(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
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
            $ext = strtolower(pathinfo($targetFull, PATHINFO_EXTENSION));
            if ($ext === 'svg') {
                $rel = preg_replace('/\.svg$/i', '.webp', $rel);
                $targetFull = public_path($rel);
            }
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
        if (! str_starts_with($rel, 'assets/img/')) {
            return response()->json(['error' => 'Invalid path'], 422);
        }

        $full = realpath(public_path($rel));
        $base = realpath(public_path('assets/img'));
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
