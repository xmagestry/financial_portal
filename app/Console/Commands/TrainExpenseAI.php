<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExpenseAIService;

class TrainExpenseAI extends Command
{
    // Match what you run in terminal
    protected $signature = 'ai:train-expense';
    protected $description = 'Train the expense categorization model from labeled expenses';

    public function handle(ExpenseAIService $svc)
    {
        $res = $svc->train();
        if ($res['ok']) {
            $this->info($res['msg']);
            return self::SUCCESS;
        }
        $this->error($res['msg']);
        return self::FAILURE;
    }
}
