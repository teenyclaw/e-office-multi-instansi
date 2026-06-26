<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class BackupController extends Controller
{
    protected function backupPath(): string
    {
        $path = storage_path('app/backups');
        File::ensureDirectoryExists($path);

        return $path;
    }

    public function index()
    {
        $files = collect(File::files($this->backupPath()))
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => round($f->getSize() / 1024, 2),
                'date' => date('d M Y H:i', $f->getMTime()),
            ])
            ->sortByDesc('date')
            ->values();

        return view('backup.index', compact('files'));
    }

    public function create()
    {
        $filename = 'backup_'.now()->format('Y_m_d_His').'.sql';
        $target = $this->backupPath().DIRECTORY_SEPARATOR.$filename;

        $db = config('database.connections.mysql');
        $command = [
            'mysqldump',
            '-h', $db['host'],
            '-P', (string) $db['port'],
            '-u', $db['username'],
        ];
        if (! empty($db['password'])) {
            $command[] = '-p'.$db['password'];
        }
        $command[] = $db['database'];

        $process = new Process($command);
        $process->setTimeout(300);

        try {
            $process->run();
            if (! $process->isSuccessful() || empty($process->getOutput())) {
                return back()->with('error', 'Backup gagal. Pastikan mysqldump tersedia di PATH server.');
            }
            File::put($target, $process->getOutput());
        } catch (\Throwable $e) {
            return back()->with('error', 'Backup gagal: '.$e->getMessage());
        }

        return back()->with('success', "Backup berhasil dibuat: {$filename}");
    }

    public function download(string $file)
    {
        $path = $this->backupPath().DIRECTORY_SEPARATOR.basename($file);
        abort_unless(File::exists($path), 404);

        return response()->download($path);
    }

    public function destroy(string $file)
    {
        $path = $this->backupPath().DIRECTORY_SEPARATOR.basename($file);
        if (File::exists($path)) {
            File::delete($path);
        }

        return back()->with('success', 'Backup dihapus.');
    }
}
