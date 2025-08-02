<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class QueueHeal extends Command
{
    protected $signature = 'queue:heal';

    protected $description = 'Починить воркеры, переотправить упавшие задачи и привести систему в порядок';

    public function handle()
    {
        $this->line('🚑 Начинаем лечение очередей...');

        // 1. Упавшие задачи
        $failedJobs = DB::table('failed_jobs')->get();
        $failedCount = $failedJobs->count();

        if ($failedCount > 0) {
            $this->warn("💥 Найдено {$failedCount} упавших задач. Повторная отправка...");

            foreach ($failedJobs as $job) {
                DB::table('jobs')->insert([
                    'queue' => $job->queue,
                    'payload' => $job->payload,
                    'attempts' => 0,
                    'available_at' => now()->timestamp,
                    'created_at' => now()->timestamp,
                ]);
            }

            DB::table('failed_jobs')->delete();
            $this->info('✅ Упавшие задачи переотправлены и очищены.');
        } else {
            $this->info('✔️ Упавших задач не найдено.');
        }

        // 2. Проверка воркеров Supervisor
        $this->line('🔍 Проверяем Supervisor...');
        $status = new Process(['sudo', 'supervisorctl', 'status']);
        $status->run();

        if (! $status->isSuccessful()) {
            $this->error('❌ Не удалось получить статус Supervisor.');

            return 1;
        }

        $output = $status->getOutput();
        $needsRestart = false;

        foreach (explode("\n", $output) as $line) {
            if (preg_match('/^(\S+)\s+(\S+)/', $line, $m)) {
                [$_, $name, $state] = $m;
                if ($state !== 'RUNNING') {
                    $this->warn("⚠️ {$name} в состоянии {$state}");
                    $needsRestart = true;
                }
            }
        }

        if ($needsRestart) {
            $this->line('🔄 Перезапускаем Supervisor...');
            $restart = new Process(['sudo', 'supervisorctl', 'restart', 'all']);
            $restart->run();
            $this->info('✅ Supervisor перезапущен.');
        } else {
            $this->info('✔️ Все воркеры Supervisor работают корректно.');
        }

        // 3. Очередь
        $pending = DB::table('jobs')->count();
        if ($pending > 0) {
            $this->warn("📋 В очереди {$pending} задач(и). Убедись, что воркеры их обрабатывают.");
        } else {
            $this->info('✅ Очередь пуста.');
        }

        $this->line('🏁 Лечение завершено.');

        return 0;
    }
}
