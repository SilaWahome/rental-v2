<?php

namespace App\Filament\Saas\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CodeAnalysisWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $phpLoc = $this->countLoc(base_path(), ['php'], ['.blade.php']);
        $bladeLoc = $this->countLoc(base_path('resources/views'), ['.blade.php']);
        $jsLoc = $this->countLoc(base_path('resources/js'), ['js', 'vue', 'ts']);
        $cssLoc = $this->countLoc(base_path('resources/css'), ['css', 'scss', 'less']);
        
        $totalLoc = $phpLoc + $bladeLoc + $jsLoc + $cssLoc;

        return [
            Stat::make('Total System Code', number_format($totalLoc) . ' lines')
                ->description('Total project lines of code')
                ->descriptionIcon('heroicon-m-code-bracket')
                ->color('primary'),
            Stat::make('PHP (Backend)', number_format($phpLoc))
                ->description('Logic & Controllers')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('info'),
            Stat::make('Blade (Templates)', number_format($bladeLoc))
                ->description('Frontend views')
                ->descriptionIcon('heroicon-m-window')
                ->color('success'),
            Stat::make('JavaScript', number_format($jsLoc))
                ->description('Interactivity')
                ->descriptionIcon('heroicon-m-command-line')
                ->color('warning'),
            Stat::make('CSS / Styling', number_format($cssLoc))
                ->description('User Interface Styles')
                ->descriptionIcon('heroicon-m-paint-brush')
                ->color('danger'),
        ];
    }

    private function countLoc(string $directory, array $extensions, array $excludeSuffixes = []): int
    {
        if (!is_dir($directory)) {
            return 0;
        }

        $lineCount = 0;
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $filename = $file->getFilename();
                $pathname = $file->getPathname();

                // Skip vendor and node_modules
                if (str_contains($pathname, 'vendor') || str_contains($pathname, 'node_modules') || str_contains($pathname, 'storage')) {
                    continue;
                }

                $isMatch = false;
                foreach ($extensions as $ext) {
                    if (str_ends_with($filename, $ext)) {
                        $isMatch = true;
                        break;
                    }
                }

                if ($isMatch) {
                    $isExcluded = false;
                    foreach ($excludeSuffixes as $suffix) {
                        if (str_ends_with($filename, $suffix)) {
                            $isExcluded = true;
                            break;
                        }
                    }

                    if (!$isExcluded) {
                        $content = file($pathname, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                        if ($content !== false) {
                            $lineCount += count($content);
                        }
                    }
                }
            }
        }

        return $lineCount;
    }
}
