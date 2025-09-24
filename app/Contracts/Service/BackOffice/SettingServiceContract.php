<?php

namespace App\Contracts\Service\BackOffice;

use Illuminate\Http\Request;

interface SettingServiceContract
{
    public function robotsTxtSave(Request $request): array;
    public function adsTxtSave(Request $request): array;

    public function queueStart(): array;
    public function queueReStart(): array;
    public function queueClear(): array;
    public function queueFlush(): array;
    public function queueMonitorPurge(): array;
    public function queueMonitorStale(): array;

    public function storageLinkGenerate(): array;

    public function robotsTxtFromRobotsTxtFile(): string;
    public function adsTxtFromAdsTxtFile(): string;
}
