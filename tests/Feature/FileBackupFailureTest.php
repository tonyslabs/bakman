<?php

namespace Tests\Feature;

use App\Models\BackupJob;
use App\Models\Target;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FileBackupFailureTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    private string $originalPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dir = sys_get_temp_dir().'/bakman-ssh-'.uniqid();
        mkdir($this->dir.'/bin', 0777, true);
        config([
            'backups.path' => $this->dir.'/backups',
            'backups.ssh_known_hosts_path' => $this->dir.'/known_hosts',
        ]);

        // Un "ssh" de mentira primero en el PATH: escribe lo que le pidamos a stderr y sale con ese código.
        $this->originalPath = (string) getenv('PATH');
        putenv('PATH='.$this->dir.'/bin:'.$this->originalPath);
    }

    protected function tearDown(): void
    {
        putenv('PATH='.$this->originalPath);
        exec('rm -rf '.escapeshellarg($this->dir));

        parent::tearDown();
    }

    private function fakeSsh(string $stderr, int $code): void
    {
        file_put_contents($this->dir.'/bin/ssh', "#!/bin/sh\nprintf '%s\\n' \"\$*\" > ".escapeshellarg($this->dir.'/args')."\nprintf '%s\\n' ".escapeshellarg($stderr)." >&2\nexit {$code}\n");
        chmod($this->dir.'/bin/ssh', 0755);
    }

    private function job(): BackupJob
    {
        $target = Target::create(['name' => 'homelab', 'hostname' => '192.0.2.10', 'ssh_port' => 22, 'ssh_user' => 'darius']);

        return BackupJob::create([
            'name' => 'config', 'type' => 'file', 'target_id' => $target->id, 'paths' => ['/etc/app', '/srv/x'],
            'schedule_cron' => '0 3 * * *', 'retention_count' => 3, 'enabled' => true,
        ]);
    }

    public function test_failed_tar_reports_the_reason_instead_of_an_empty_message(): void
    {
        $this->fakeSsh("tar: Eliminando la `/' inicial de los nombres\ntar: /srv/x/secret.yaml: No se puede efectuar open: Permiso denegado\ntar: Se sale con estado de fallo debido a errores anteriores", 2);

        try {
            app(BackupService::class)->runFileBackup($this->job());
            $this->fail('Debía fallar.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('tar salió con código 2', $e->getMessage());
            $this->assertStringContainsString('/srv/x/secret.yaml: No se puede efectuar open: Permiso denegado', $e->getMessage());
            $this->assertStringNotContainsString('Eliminando la', $e->getMessage());

            // El stderr de tar no se descarta en el servidor remoto: por eso llega el motivo.
            $args = (string) file_get_contents($this->dir.'/args');
            $this->assertStringContainsString("tar czf - '/etc/app' '/srv/x'", $args);
            $this->assertStringNotContainsString('2>/dev/null', $args);
        }
    }

    public function test_failed_backup_leaves_no_partial_file_behind(): void
    {
        $this->fakeSsh('tar: algo falló', 2);

        try {
            app(BackupService::class)->runFileBackup($job = $this->job());
        } catch (\RuntimeException) {
        }

        $this->assertSame([], glob(config('backups.path').'/homelab/config/*') ?: []);
    }

    public function test_message_formatting(): void
    {
        $this->assertSame(
            'ssh/tar falló: Falló la conexión SSH: ssh: connect to host 192.0.2.10 port 22: Connection refused',
            BackupService::tarFailureMessage(255, "Warning: Permanently added '192.0.2.10' (ED25519) to the list of known hosts.\nssh: connect to host 192.0.2.10 port 22: Connection refused\n"),
        );
        $this->assertSame('ssh/tar falló: tar salió con código 2 (sin mensaje de error)', BackupService::tarFailureMessage(2, "tar: Removing leading `/' from member names\n"));

        $many = implode("\n", array_map(fn ($i) => "tar: /a/f{$i}: Permiso denegado", range(1, 8)));
        $this->assertStringContainsString('(+3 líneas)', BackupService::tarFailureMessage(2, $many));
        $this->assertLessThanOrEqual(1100, strlen(BackupService::tarFailureMessage(2, str_repeat('x', 5000))));
    }
}
