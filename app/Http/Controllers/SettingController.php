<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        return view('admin.settings.configuration', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            if ($key === '_token') continue;

            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('settings', 'public');
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $path]);
            } else {
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
        return response()->json(['success' => true]);
    }

    public function downloadBackups(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $from = \Carbon\Carbon::parse($request->from_date)->startOfDay();
        $to = \Carbon\Carbon::parse($request->to_date)->endOfDay();

        $backupDir = storage_path('app/backups');
        if (!\Illuminate\Support\Facades\File::exists($backupDir)) {
            return back()->with('error', 'No backups directory found. Please ensure a backup has been generated first.');
        }

        $files = \Illuminate\Support\Facades\File::files($backupDir);
        $matchedFiles = [];

        foreach ($files as $file) {
            $fileTime = \Carbon\Carbon::createFromTimestamp(filemtime($file));
            if ($fileTime->between($from, $to)) {
                $matchedFiles[] = $file;
            }
        }

        if (count($matchedFiles) === 0) {
            return back()->with('error', 'No backups found in the selected date range.');
        }

        if (count($matchedFiles) === 1) {
            return response()->download($matchedFiles[0]);
        }

        $zipFileName = 'backups_' . now()->format('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
            foreach ($matchedFiles as $file) {
                $zip->addFile($file->getPathname(), $file->getFilename());
            }
            $zip->close();
            return response()->download($zipPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Could not create zip archive.');
    }
}
