<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Repositories\BookRepository;
use App\Services\BookCacheService;
use Illuminate\Console\Command;

class BenchmarkBookQueries extends Command
{
    protected $signature = 'benchmark:books {--iterations=100 : Number of iterations per query}';

    protected $description = 'Run performance benchmarks for book catalog, ISBN lookup, and category filter queries.';

    public function handle(): int
    {
        $iterations = (int) $this->option('iterations');
        $this->info("Running benchmark with {$iterations} iterations...");

        $bookRepository = new BookRepository();
        $cacheService = new BookCacheService();

        $this->info('Warming query data...');
        $sampleIsbn = Book::where('is_active', true)->inRandomOrder()->value('isbn');
        $sampleCategoryId = Book::where('is_active', true)->inRandomOrder()->value('category_id');

        if (! $sampleIsbn || ! $sampleCategoryId) {
            $this->error('No active book records found. Seed some data first.');
            return self::FAILURE;
        }

        $this->runBenchmark('Catalog listing', $iterations, 100, fn () => $bookRepository->activeCatalog(100));
        $this->runBenchmark('ISBN lookup', $iterations, 50, fn () => $cacheService->getBookByIsbn($sampleIsbn));
        $this->runBenchmark('Category filter', $iterations, 150, fn () => $bookRepository->categoryFilter($sampleCategoryId, 100));

        return self::SUCCESS;
    }

    protected function runBenchmark(string $label, int $iterations, float $targetMs, callable $callback): void
    {
        $metrics = collect();

        // Warmup
        $callback();

        for ($i = 0; $i < $iterations; $i++) {
            $start = microtime(true);
            $callback();
            $elapsed = (microtime(true) - $start) * 1000;
            $metrics->push($elapsed);
        }

        $average = $metrics->average();
        $minimum = $metrics->min();
        $maximum = $metrics->max();
        $total = $metrics->sum();

        $this->info("{$label}: avg={$this->formatMs($average)} ms, min={$this->formatMs($minimum)} ms, max={$this->formatMs($maximum)} ms, total={$this->formatMs($total)} ms");

        if ($average > $targetMs) {
            $this->warn("{$label} did not meet the target of {$targetMs} ms. Average is {$this->formatMs($average)} ms.");
            exit(1);
        }
    }

    protected function formatMs(float $milliseconds): string
    {
        return number_format($milliseconds, 2, '.', '');
    }
}
