<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Update extends BaseController
{
    public function index()
    {
        return view('admin/update/index', [
            'title'  => 'Update Aplikasi',
            'branch' => $this->gitInfo('rev-parse --abbrev-ref HEAD'),
            'commit' => $this->gitInfo('log -1 --pretty=format:%h|%s|%ci'),
            'status' => $this->gitInfo('status --porcelain'),
        ]);
    }

    public function run()
    {
        if (! function_exists('proc_open')) {
            return redirect()->to(base_url('admin/update'))->with('error', 'Fungsi proc_open dinonaktifkan di php.ini. Tidak bisa menjalankan perintah update.');
        }

        $root = defined('ROOTPATH') ? ROOTPATH : dirname(__DIR__, 3);

        $steps = [];

        // 1. git pull --ff-only
        $git = $this->gitBinary();
        $pull = $this->runCommand([$git, '-c', 'credential.interactive=never', 'pull', '--ff-only'], $root, 120);
        $steps[] = [
            'label'     => 'Git Pull',
            'command'   => 'git pull --ff-only',
            'exit_code' => $pull['exit_code'],
            'output'    => $pull['output'],
        ];

        $success = $pull['exit_code'] === 0;

        // 2. php spark migrate (hanya jika pull berhasil)
        if ($pull['exit_code'] === 0) {
            $php = $this->phpBinary();
            $migrate = $this->runCommand([$php, 'spark', 'migrate'], $root, 120);
            $steps[] = [
                'label'     => 'Migrasi Database',
                'command'   => 'php spark migrate',
                'exit_code' => $migrate['exit_code'],
                'output'    => $migrate['output'],
            ];

            $success = $migrate['exit_code'] === 0;
        } else {
            $steps[] = [
                'label'     => 'Migrasi Database',
                'command'   => 'php spark migrate',
                'exit_code' => null,
                'output'    => 'Dilewati karena git pull gagal.',
            ];
        }

        return redirect()->to(base_url('admin/update'))->with('update_result', [
            'success' => $success,
            'steps'   => $steps,
            'time'    => date('Y-m-d H:i:s'),
        ]);
    }

    private function gitInfo(string $args): string
    {
        if (! function_exists('proc_open')) {
            return '';
        }

        $root = defined('ROOTPATH') ? ROOTPATH : dirname(__DIR__, 3);
        $parts = array_merge([$this->gitBinary()], preg_split('/\s+/', trim($args)) ?: []);
        $result = $this->runCommand($parts, $root, 15);

        return $result['exit_code'] === 0 ? trim($result['output']) : '';
    }

    private function gitBinary(): string
    {
        $configured = trim((string) env('GIT_BINARY', ''));

        if ($configured !== '' && is_file($configured)) {
            return $configured;
        }

        $candidates = [
            'C:/Program Files/Git/cmd/git.exe',
            'C:/Program Files/Git/bin/git.exe',
            'C:/Program Files (x86)/Git/cmd/git.exe',
            'C:/xampp/git/bin/git.exe',
            'C:/Users/Premio/AppData/Local/hermes/git/cmd/git.exe',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return 'git';
    }

    private function phpBinary(): string
    {
        $configured = trim((string) env('PHP_BINARY', ''));

        if ($configured !== '' && is_file($configured)) {
            return $configured;
        }

        if (PHP_BINARY !== '' && preg_match('/^php(\.exe)?$/i', basename(PHP_BINARY)) && is_file(PHP_BINARY)) {
            return PHP_BINARY;
        }

        $candidate = PHP_BINDIR . DIRECTORY_SEPARATOR . (DIRECTORY_SEPARATOR === '\\' ? 'php.exe' : 'php');

        if (is_file($candidate)) {
            return $candidate;
        }

        return 'php';
    }

    /**
     * Menjalankan perintah tanpa shell dan mengembalikan exit code + output.
     *
     * @return array{exit_code:int, output:string}
     */
    private function runCommand(array $command, string $cwd, int $timeout = 90): array
    {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($command, $descriptors, $pipes, $cwd);

        if (! is_resource($process)) {
            return ['exit_code' => -1, 'output' => 'Gagal menjalankan perintah: ' . implode(' ', $command)];
        }

        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $output = '';
        $start = microtime(true);
        $exitCode = null;
        $timedOut = false;

        while (true) {
            $output .= stream_get_contents($pipes[1]);
            $output .= stream_get_contents($pipes[2]);

            $status = proc_get_status($process);

            if (! $status['running']) {
                $exitCode = $status['exitcode'];
                break;
            }

            if ((microtime(true) - $start) > $timeout) {
                $timedOut = true;
                proc_terminate($process);
                break;
            }

            usleep(100000);
        }

        $output .= stream_get_contents($pipes[1]);
        $output .= stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $closeCode = proc_close($process);

        if ($exitCode === null || $exitCode === -1) {
            $exitCode = $closeCode;
        }

        if ($timedOut) {
            $output .= "\nPerintah dihentikan karena melebihi batas waktu {$timeout} detik.";
            $exitCode = 124;
        }

        return [
            'exit_code' => (int) $exitCode,
            'output'    => trim($output),
        ];
    }
}
