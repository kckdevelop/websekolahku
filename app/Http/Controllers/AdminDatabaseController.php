<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDO;

class AdminDatabaseController extends Controller
{
    private string $backupDir = 'backups';

    public function index()
    {
        $disk = Storage::disk('local');
        if (!$disk->exists($this->backupDir)) {
            $disk->makeDirectory($this->backupDir);
        }

        $files = collect($disk->files($this->backupDir))
            ->filter(fn ($path) => str_ends_with(strtolower($path), '.sql'))
            ->map(function ($path) use ($disk) {
                return [
                    'name'          => basename($path),
                    'size'          => $disk->size($path),
                    'last_modified' => $disk->lastModified($path),
                ];
            })
            ->sortByDesc('last_modified')
            ->values();

        $dbName = DB::connection()->getDatabaseName();
        $driver = DB::getDriverName();

        return view('admin.database.index', compact('files', 'dbName', 'driver'));
    }

    public function backup(Request $request)
    {
        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'])) {
            return back()->with('error', "Driver database ({$driver}) belum didukung untuk backup SQL otomatis.");
        }

        @set_time_limit(300);

        $disk = Storage::disk('local');
        if (!$disk->exists($this->backupDir)) {
            $disk->makeDirectory($this->backupDir);
        }

        $dbName = DB::connection()->getDatabaseName();
        $filename = 'backup_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $dbName) . '_' . date('Y-m-d_His') . '.sql';
        $fullPath = $disk->path($this->backupDir . '/' . $filename);

        $this->exportMysqlToFile($fullPath, $dbName);

        if ($request->input('action') === 'download') {
            return response()->download($fullPath, $filename, [
                'Content-Type' => 'application/sql',
            ]);
        }

        return redirect()->route('admin.database.index')
            ->with('success', "Backup database berhasil dibuat: {$filename}");
    }

    public function download(string $filename)
    {
        $safeName = basename($filename);
        $path = $this->backupDir . '/' . $safeName;

        if (!Storage::disk('local')->exists($path)) {
            return redirect()->route('admin.database.index')->with('error', 'File backup tidak ditemukan.');
        }

        return response()->download(Storage::disk('local')->path($path), $safeName, [
            'Content-Type' => 'application/sql',
        ]);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|file|max:102400',
        ], [
            'sql_file.required' => 'Pilih file .sql yang akan di-restore.',
            'sql_file.max'      => 'Ukuran file maksimal 100 MB.',
        ]);

        $file = $request->file('sql_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['sql', 'txt'])) {
            return back()->with('error', 'Format file harus .sql.');
        }

        try {
            $count = $this->executeSqlFile($file->getRealPath());
            return redirect()->route('admin.database.index')
                ->with('success', "Restore database berhasil dijalankan ({$count} perintah SQL dieksekusi).");
        } catch (\Throwable $e) {
            return redirect()->route('admin.database.index')
                ->with('error', 'Gagal melakukan restore: ' . $e->getMessage());
        }
    }

    public function restoreFromFile(string $filename)
    {
        $safeName = basename($filename);
        $path = $this->backupDir . '/' . $safeName;

        if (!Storage::disk('local')->exists($path)) {
            return redirect()->route('admin.database.index')->with('error', 'File backup tidak ditemukan.');
        }

        try {
            $count = $this->executeSqlFile(Storage::disk('local')->path($path));
            return redirect()->route('admin.database.index')
                ->with('success', "Restore dari {$safeName} berhasil ({$count} perintah SQL dieksekusi).");
        } catch (\Throwable $e) {
            return redirect()->route('admin.database.index')
                ->with('error', 'Gagal melakukan restore: ' . $e->getMessage());
        }
    }

    public function destroy(string $filename)
    {
        $safeName = basename($filename);
        $path = $this->backupDir . '/' . $safeName;

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
            return redirect()->route('admin.database.index')
                ->with('success', "File backup {$safeName} berhasil dihapus.");
        }

        return redirect()->route('admin.database.index')->with('error', 'File backup tidak ditemukan.');
    }

    private function exportMysqlToFile(string $fullPath, string $dbName): void
    {
        $pdo = DB::connection()->getPdo();
        $handle = fopen($fullPath, 'wb');

        fwrite($handle, "-- Database Backup: {$dbName}\n");
        fwrite($handle, "-- Generated: " . date('Y-m-d H:i:s') . "\n\n");
        fwrite($handle, "SET NAMES utf8mb4;\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

        $tablesStmt = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
        $tables = $tablesStmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $escapedTable = str_replace('`', '``', $table);

            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Struktur tabel `{$escapedTable}`\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$escapedTable}`;\n");

            $createStmt = $pdo->query("SHOW CREATE TABLE `{$escapedTable}`")->fetch(PDO::FETCH_ASSOC);
            $createSql = $createStmt['Create Table'] ?? array_values($createStmt)[1];
            fwrite($handle, $createSql . ";\n\n");

            $rowsStmt = $pdo->query("SELECT * FROM `{$escapedTable}`");
            $batch = [];
            $columnsHeader = null;

            while ($row = $rowsStmt->fetch(PDO::FETCH_ASSOC)) {
                if ($columnsHeader === null) {
                    $cols = array_map(fn ($c) => '`' . str_replace('`', '``', $c) . '`', array_keys($row));
                    $columnsHeader = '(' . implode(', ', $cols) . ')';
                }

                $vals = array_map(function ($val) use ($pdo) {
                    if ($val === null) {
                        return 'NULL';
                    }
                    return $pdo->quote((string) $val);
                }, array_values($row));

                $batch[] = '(' . implode(', ', $vals) . ')';

                if (count($batch) >= 100) {
                    fwrite($handle, "INSERT INTO `{$escapedTable}` {$columnsHeader} VALUES\n" . implode(",\n", $batch) . ";\n");
                    $batch = [];
                }
            }

            if (!empty($batch)) {
                fwrite($handle, "INSERT INTO `{$escapedTable}` {$columnsHeader} VALUES\n" . implode(",\n", $batch) . ";\n");
            }

            fwrite($handle, "\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);
    }

    private function executeSqlFile(string $filePath): int
    {
        @set_time_limit(300);

        $pdo = DB::connection()->getPdo();
        $sql = file_get_contents($filePath);
        if ($sql === false) {
            throw new \RuntimeException('Tidak dapat membaca file SQL.');
        }

        $statements = $this->splitSqlStatements($sql);
        $executed = 0;

        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        try {
            foreach ($statements as $statement) {
                $trimmed = trim($statement);
                if ($trimmed === '') {
                    continue;
                }
                $pdo->exec($trimmed);
                $executed++;
            }
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        }

        return $executed;
    }

    private function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $buffer = '';
        $length = strlen($sql);
        $inSingleQuote = false;
        $inDoubleQuote = false;
        $inBacktick = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $next = $i + 1 < $length ? $sql[$i + 1] : '';

            // Skip -- line comments outside quotes
            if (!$inSingleQuote && !$inDoubleQuote && !$inBacktick && $char === '-' && $next === '-') {
                while ($i < $length && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            // Skip # line comments outside quotes
            if (!$inSingleQuote && !$inDoubleQuote && !$inBacktick && $char === '#') {
                while ($i < $length && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            // Skip /* ... */ block comments outside quotes
            if (!$inSingleQuote && !$inDoubleQuote && !$inBacktick && $char === '/' && $next === '*') {
                $i += 2;
                while ($i + 1 < $length && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                    $i++;
                }
                $i++;
                continue;
            }

            if ($char === '\\' && ($inSingleQuote || $inDoubleQuote)) {
                $buffer .= $char . $next;
                $i++;
                continue;
            }

            if ($char === "'" && !$inDoubleQuote && !$inBacktick) {
                $inSingleQuote = !$inSingleQuote;
            } elseif ($char === '"' && !$inSingleQuote && !$inBacktick) {
                $inDoubleQuote = !$inDoubleQuote;
            } elseif ($char === '`' && !$inSingleQuote && !$inDoubleQuote) {
                $inBacktick = !$inBacktick;
            }

            if ($char === ';' && !$inSingleQuote && !$inDoubleQuote && !$inBacktick) {
                if (trim($buffer) !== '') {
                    $statements[] = $buffer;
                }
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        if (trim($buffer) !== '') {
            $statements[] = $buffer;
        }

        return $statements;
    }
}

