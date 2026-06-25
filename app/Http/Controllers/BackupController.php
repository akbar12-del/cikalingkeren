<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BackupController extends Controller
{
    // List of business tables to backup and restore in dependency order
    protected array $tables = [
        'users',
        'categories',
        'racks',
        'products',
        'price_history',
        'transactions',
        'transaction_items',
        'stock_alerts',
        'activity_logs',
        'attendances'
    ];

    public function index()
    {
        $backups = Backup::orderBy('backup_date', 'desc')->get();
        
        // Calculate storage size of the backup folder
        $totalSize = 0;
        if (Storage::disk('local')->exists('backups')) {
            $files = Storage::disk('local')->files('backups');
            foreach ($files as $file) {
                $totalSize += Storage::disk('local')->size($file);
            }
        }
        
        return view('backup.index', compact('backups', 'totalSize'));
    }

    public function createBackup()
    {
        try {
            $spreadsheet = new Spreadsheet();
            $spreadsheet->removeSheetByIndex(0); // Remove default sheet

            foreach ($this->tables as $tableName) {
                $sheet = $spreadsheet->createSheet();
                $sheet->setTitle($tableName);

                $dbColumns = Schema::getColumnListing($tableName);
                
                // Write headers
                $sheet->fromArray([$dbColumns], null, 'A1', true);

                // Get all rows
                $rows = DB::table($tableName)->get();
                if ($rows->isNotEmpty()) {
                    $data = [];
                    foreach ($rows as $row) {
                        $rowData = [];
                        foreach ($dbColumns as $col) {
                            $rowData[] = $row->{$col} ?? null;
                        }
                        $data[] = $rowData;
                    }
                    $sheet->fromArray($data, null, 'A2', true);
                }
                
                // Auto-fit column width
                foreach ($sheet->getColumnIterator() as $column) {
                    $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
                }
            }

            // Create directory if not exists
            if (!Storage::disk('local')->exists('backups')) {
                Storage::disk('local')->makeDirectory('backups');
            }

            $fileName = 'backup_' . date('Ymd_His') . '.xlsx';
            $tempFile = tempnam(sys_get_temp_dir(), 'backup_');
            
            $writer = new Xlsx($spreadsheet);
            $writer->save($tempFile);
            
            Storage::disk('local')->putFileAs('backups', new \Illuminate\Http\File($tempFile), $fileName);
            unlink($tempFile);

            // Record in database
            $backup = Backup::create([
                'backup_location' => 'Local Disk',
                'status' => 'Success',
                'file_path' => 'backups/' . $fileName,
                'backup_date' => now(),
            ]);

            // Log activity
            ActivityLog::create([
                'user_id' => auth()->user()->user_id,
                'activity_type' => 'backup_create',
                'description' => 'Membuat backup database ke file Excel: ' . $fileName,
            ]);

            // Return file download
            return Storage::disk('local')->download($backup->file_path, $fileName);

        } catch (\Exception $e) {
            // Record failure in database
            Backup::create([
                'backup_location' => 'Local Disk',
                'status' => 'Failed: ' . substr($e->getMessage(), 0, 40),
                'file_path' => '',
                'backup_date' => now(),
            ]);

            return back()->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    public function download($id)
    {
        $backup = Backup::findOrFail($id);
        
        if (!Storage::disk('local')->exists($backup->file_path)) {
            return back()->with('error', 'File backup tidak ditemukan di storage.');
        }

        return Storage::disk('local')->download($backup->file_path, basename($backup->file_path));
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:xlsx,xls',
            'confirm_username' => 'required'
        ]);

        // Security check
        if ($request->confirm_username !== auth()->user()->username) {
            return back()->with('error', 'Konfirmasi nama pengguna tidak cocok. Silakan coba lagi.');
        }

        $file = $request->file('backup_file');
        
        return $this->performRestore($file->getRealPath(), $file->getClientOriginalName());
    }

    public function restoreFromHistory($id, Request $request)
    {
        $request->validate([
            'confirm_username' => 'required'
        ]);

        // Security check
        if ($request->confirm_username !== auth()->user()->username) {
            return back()->with('error', 'Konfirmasi nama pengguna tidak cocok. Silakan coba lagi.');
        }

        $backup = Backup::findOrFail($id);

        if (!Storage::disk('local')->exists($backup->file_path)) {
            return back()->with('error', 'File backup tidak ditemukan di storage.');
        }

        $filePath = Storage::disk('local')->path($backup->file_path);
        
        return $this->performRestore($filePath, basename($backup->file_path));
    }

    public function destroy($id)
    {
        $backup = Backup::findOrFail($id);

        if ($backup->file_path && Storage::disk('local')->exists($backup->file_path)) {
            Storage::disk('local')->delete($backup->file_path);
        }

        $backup->delete();

        ActivityLog::create([
            'user_id' => auth()->user()->user_id,
            'activity_type' => 'backup_delete',
            'description' => 'Menghapus file backup dari riwayat: ' . basename($backup->file_path),
        ]);

        return back()->with('success', 'File backup berhasil dihapus.');
    }

    private function performRestore(string $filePath, string $fileName)
    {
        try {
            $spreadsheet = IOFactory::load($filePath);

            // Validate sheets
            foreach (['users', 'categories', 'products'] as $coreSheet) {
                if (!$spreadsheet->getSheetByName($coreSheet)) {
                    return back()->with('error', "Format backup tidak valid. Sheet '$coreSheet' tidak ditemukan.");
                }
            }

            DB::beginTransaction();
            DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

            foreach ($this->tables as $tableName) {
                $sheet = $spreadsheet->getSheetByName($tableName);
                if (!$sheet) {
                    continue;
                }

                // Delete table content (transaction-safe)
                DB::table($tableName)->delete();

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                if ($highestRow < 2) {
                    continue;
                }

                // Read headers
                $headers = $sheet->rangeToArray('A1:' . $highestColumn . '1', null, true, false)[0];
                $headers = array_filter($headers, fn($val) => !is_null($val) && $val !== '');
                $headerCount = count($headers);

                $dbColumns = Schema::getColumnListing($tableName);
                $dbColumnsFlip = array_flip($dbColumns);

                $insertData = [];

                for ($row = 2; $row <= $highestRow; $row++) {
                    $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, null, true, false)[0];
                    $rowData = array_slice($rowData, 0, $headerCount);
                    
                    $item = array_combine($headers, $rowData);
                    $item = array_intersect_key($item, $dbColumnsFlip);

                    // Normalize empty cells
                    foreach ($item as $key => $val) {
                        if ($val === '') {
                            $item[$key] = null;
                        }
                    }

                    $insertData[] = $item;

                    if (count($insertData) >= 500) {
                        DB::table($tableName)->insert($insertData);
                        $insertData = [];
                    }
                }

                if (!empty($insertData)) {
                    DB::table($tableName)->insert($insertData);
                }
            }

            DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
            DB::commit();

            // Log activity
            ActivityLog::create([
                'user_id' => auth()->user()->user_id,
                'activity_type' => 'backup_restore',
                'description' => 'Melakukan restore database dari Excel: ' . $fileName,
            ]);

            return back()->with('success', 'Database berhasil di-restore ke kondisi file backup: ' . $fileName);

        } catch (\Exception $e) {
            DB::rollBack();
            DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
            return back()->with('error', 'Gagal me-restore database: ' . $e->getMessage());
        }
    }
}
