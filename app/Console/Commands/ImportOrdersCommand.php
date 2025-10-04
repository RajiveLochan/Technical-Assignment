<?php

// app/Console/Commands/ImportOrdersCommand.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use League\Csv\Reader;
use App\Jobs\ProcessOrderJob;

class ImportOrdersCommand extends Command
{
    protected $signature = 'orders:import {file}';
    protected $description = 'Import orders from a CSV file and dispatch jobs';

    public function handle()
    {
        $file = $this->argument('file');
        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0);

        foreach ($csv as $record) {
            ProcessOrderJob::dispatch($record)->onQueue('orders');
        }

        $this->info("Orders import queued successfully!");
    }
}
