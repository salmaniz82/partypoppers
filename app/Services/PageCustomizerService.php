<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageCustomizerService
{
    public function templates(): array
    {
        $disk = Storage::disk('local');
        $files = collect($disk->files('page-customizer/templates'))
            ->merge(collect(File::glob(storage_path('app/page-customizer/templates/*.json')) ?: [])
                ->map(fn (string $file) => 'page-customizer/templates/'.basename($file)))
            ->unique()
            ->filter(fn (string $path) => Str::endsWith($path, '.json'))
            ->values();

        return $files->map(function (string $path) use ($disk) {
            $data = $this->readTemplate($path) ?: [];

            return [
                'path' => $path,
                'name' => $data['name'] ?? Str::headline(basename($path, '.json')),
                'title' => $data['title'] ?? null,
            ];
        })->all();
    }

    public function templateOptions(): array
    {
        return collect($this->templates())->pluck('name', 'path')->all();
    }

    public function readTemplate(?string $path): ?array
    {
        if (! $path || ! $this->isAllowedTemplatePath($path)) {
            return null;
        }

        $disk = Storage::disk('local');
        if ($disk->exists($path)) {
            $data = json_decode($disk->get($path), true);

            return is_array($data) ? $data : null;
        }

        $fallback = storage_path('app/'.$path);
        $data = is_file($fallback) ? json_decode(File::get($fallback), true) : null;

        return is_array($data) ? $data : null;
    }

    public function writeTemplate(string $path, array $payload): void
    {
        abort_unless($this->isAllowedTemplatePath($path), 422);

        $page = [
            'name' => $payload['name'] ?? 'Custom page',
            'title' => $payload['title'] ?? '',
            'template' => $payload['template'] ?? 'page',
            'order' => array_values(array_filter($payload['order'] ?? [], 'is_string')),
            'sections' => [],
        ];

        foreach (($payload['sections'] ?? []) as $id => $section) {
            if (! is_string($id) || ! preg_match('/^[a-z0-9_-]+$/i', $id) || ! is_array($section)) {
                continue;
            }

            $page['sections'][$id] = [
                'type' => $this->sanitizeHandle($section['type'] ?? $id),
                'disabled' => ! empty($section['disabled']),
                'data' => is_array($section['data'] ?? null) ? $section['data'] : [],
            ];
        }

        Storage::disk('local')->put($path, json_encode($page, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
        File::ensureDirectoryExists(dirname(storage_path('app/'.$path)));
        File::put(storage_path('app/'.$path), json_encode($page, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
    }

    public function sectionSchemas(): array
    {
        $schemas = [];
        foreach (File::glob(resource_path('page-customizer/sections/schema/*.json')) ?: [] as $file) {
            $schema = json_decode(File::get($file), true);
            if (is_array($schema) && isset($schema['id'], $schema['schema'])) {
                $schemas[] = $schema;
            }
        }

        usort($schemas, fn (array $left, array $right) => strcmp($left['id'], $right['id']));

        return ['schema_path' => 'resources/page-customizer/sections/schema', 'sections' => $schemas];
    }

    public function render(?string $path, bool $fullPage = false): string
    {
        $template = $this->readTemplate($path);
        if (! $template) {
            return '';
        }

        $allSections = $this->allSectionData($template);
        $html = '';

        foreach (($template['order'] ?? []) as $sectionId) {
            if (! $fullPage && in_array($sectionId, ['header', 'footer'], true)) {
                continue;
            }

            $html .= $this->renderSection($template, (string) $sectionId, $allSections);
        }

        return $html;
    }

    private function renderSection(array $template, string $sectionId, array $allSections): string
    {
        $section = $template['sections'][$sectionId] ?? null;
        if (! is_array($section) || ! empty($section['disabled'])) {
            return '';
        }

        $type = $this->sanitizeHandle($section['type'] ?? $sectionId);
        $file = resource_path("page-customizer/sections/{$type}.php");
        if (! is_file($file)) {
            return '';
        }

        $data = $section['data'] ?? [];
        require_once app_path('Support/page_customizer_helpers.php');

        ob_start();
        include $file;

        return (string) ob_get_clean();
    }

    private function allSectionData(array $template): array
    {
        $data = [];
        foreach (($template['sections'] ?? []) as $id => $section) {
            if (is_array($section)) {
                $data[$id] = $section['data'] ?? [];
            }
        }

        return $data;
    }

    private function isAllowedTemplatePath(string $path): bool
    {
        return str_starts_with($path, 'page-customizer/templates/')
            && Str::endsWith($path, '.json')
            && ! str_contains($path, '..');
    }

    private function sanitizeHandle(string $value): string
    {
        return preg_match('/^[a-z0-9_-]+$/i', $value) ? $value : '';
    }
}
