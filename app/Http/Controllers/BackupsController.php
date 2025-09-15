<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use DirectoryIterator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZanySoft\Zip\Zip;
use ZipArchive;

class BackupsController extends Controller
{
    public function index()
    {
        $backups = Backup::orderByDesc('id')->get();
        return view('backups.index', compact('backups'));
    }
    public function download(Backup $backup)
    {
        try {
            return response()->download(public_path('storage/backups/' . $backup->path));
        } catch (\Throwable $th) {
            $backup->delete();
            return back()->withErrors(['الملف غير موجود']);
        }
    }
    public function store(Request $request)
    {

        try {
            $unique_id = Str::random(50);
            $filename = create_database_backup($unique_id);
            DB::beginTransaction();
            $backup = new Backup();
            $backup->user_id = Auth::id();
            $backup->unique_id = $unique_id;
            $backup->path = $filename;
            $backup->save();
            $filename =  'db-' . $backup->id . '-backup-' . date('Y-m-d') . '.zip';
            $zip = new ZipArchive;
            if ($zip->open(public_path('storage/backups/' . $filename), ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

                $files = File::files(public_path('storage/backups/' . $unique_id));
                foreach ($files as $key => $value) {
                    $relativeNameInZipFile = basename($value);
                    $zip->addFile($value, $relativeNameInZipFile);
                }
                $zip->setPassword('secret');
                $zip->close();
            }

            $backup->path =  $filename;
            $backup->save();

            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('backups.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('backups.index')->with('success', ["تم إنشاء نسخة إحتياطية من قاعدة البيانات بنجاح"]);
    }
}
