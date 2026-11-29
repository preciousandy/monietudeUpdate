<?php

namespace App\Console\Commands;

use App\Models\DepositSettlement;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettlePendingDeposits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'balance:settle-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Settle mature pending deposits into user withdrawable balances';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pending = DepositSettlement::where('status', DepositSettlement::STATUS_PENDING)
            ->where('matures_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($pending as $settlement) {
            DB::transaction(function () use ($settlement, &$count) {
                /** @var User $user */
                $user = User::where('id', $settlement->user_id)->lockForUpdate()->first();
                if ($user) {
                    $user->withdrawable_balance += $settlement->amount;
                    $user->save();

                    $settlement->update([
                        'status' => DepositSettlement::STATUS_SETTLED,
                        'settled_at' => now(),
                    ]);

                    $count++;
                }
            });
        }

        $this->info("Settled {$count} pending deposit(s).");
        return Command::SUCCESS;
    }
}
