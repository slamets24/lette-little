<?php

namespace App\Console\Commands;

use App\Services\Order\ExpiredBankTransferCanceller;
use Illuminate\Console\Command;

class CancelExpiredBankTransfersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-expired-transfers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel unpaid bank transfer orders past the payment window and release their stock';

    /**
     * Execute the console command.
     */
    public function handle(ExpiredBankTransferCanceller $canceller): int
    {
        $result = $canceller->cancelExpired();

        $this->info(sprintf('Cancelled %d expired order(s); %d failed.', $result['cancelled'], $result['failed']));

        return $result['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
