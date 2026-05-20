<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MassBookSeeder extends Seeder
{
    private const CHUNK_SIZE = 5000;
    private const SQLITE_CHUNK_SIZE = 50;
    private const TOTAL_RECORDS = 1000000;

    protected function log(string $message): void
    {
        if ($this->command) {
            $this->command->info($message);
            return;
        }

        echo $message . PHP_EOL;
    }

    protected function getChunkSize(): int
    {
        return DB::getDriverName() === 'sqlite' ? self::SQLITE_CHUNK_SIZE : self::CHUNK_SIZE;
    }

    public function run(): void
    {
        $categoryIds = Category::pluck('id')->all();

        if (empty($categoryIds)) {
            $this->log('Skipping MassBookSeeder because no categories exist.');
            return;
        }

        $inserted = 0;
        $startTime = microtime(true);
        $this->log("🌱 Starting to seed " . self::TOTAL_RECORDS . " books in batches of " . $this->getChunkSize() . "...");

        while ($inserted < self::TOTAL_RECORDS) {
            $batchSize = min($this->getChunkSize(), self::TOTAL_RECORDS - $inserted);
            $books = Book::factory()->count($batchSize)->make()->toArray();

            DB::table('books')->insert($books);
            $inserted += $batchSize;

            $progress = round(($inserted / self::TOTAL_RECORDS) * 100, 1);
            $this->log("✓ {$inserted} / " . self::TOTAL_RECORDS . " ({$progress}%)");

            if (($inserted / self::CHUNK_SIZE) % 10 === 0) {
                unset($books);
                gc_collect_cycles();
                $elapsed = microtime(true) - $startTime;
                $this->log("  [Garbage collected at chunk {$inserted}. Elapsed: {$elapsed}s]");
            }
        }

        $elapsed = microtime(true) - $startTime;
        $this->log("✅ Seeding complete! " . self::TOTAL_RECORDS . " records in {$elapsed} seconds.");
    }
}
