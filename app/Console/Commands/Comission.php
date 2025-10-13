<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\models\Wallet;
use App\User;
use App\models\Bidding;
use App\models\Referral;

use App\models\MatkaJantari;
class Comission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'calculate:comission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(Wallet $refer)
    {
        $get = User::get();
        foreach($get as $g)
        {
            $walletAmount = $refer->balance($g->id);
            // harup
            $totalBidding = Bidding::where("fk_user_id", $g->id)
                            ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                            ->where('status', 'loss')
                            ->where('comission', null)
                            ->sum('amount');
            $totalWin = Bidding::where("fk_user_id", $g->id)
                        ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                        ->where('status', 'win')
                        ->where('comission', null)
                        ->sum('amount');

            // matka

            $tb = MatkaJantari::where("fk_user_id", $g->id)
                    ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                    ->where('status', 'loss')
                    ->where('commission_id', null)
                    ->sum('amount');
            $tj = MatkaJantari::where("fk_user_id", $g->id)
                ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                ->where('status', 'loss')
                ->where('type', 'j')
                ->where('commission_id', null)
                ->sum('amount');

            $th = MatkaJantari::where("fk_user_id", $g->id)
                ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                ->where('status', 'loss')
                ->where('type', '!=','j')
                ->where('commission_id', null)
                ->sum('amount');
            
            $tjw = MatkaJantari::where("fk_user_id", $g->id)
                ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                ->where('status', 'win')
                ->where('type', 'j')
                ->where('commission_id', null)
                ->sum('amount');

            $thw = MatkaJantari::where("fk_user_id", $g->id)
                ->whereDate('created_at', '=', date('Y-m-d', strtotime('-1 days')))
                ->where('status', 'win')
                ->where('type', '!=','j')
                ->where('commission_id', null)
                ->sum('amount');
            $totalBidding = $totalBidding+$tj+$th;
            $totalWin = ($totalWin*9)+($tjw*90)+($thw*9);
            // dd($totalBi);
            if($totalBidding > 0)
            {
                $profit = $totalBidding - $totalWin;
                if($profit>0)
                {   
                    $parent = Referral::where('fk_referral_user_id', $g->id)->first();
                    if ($parent) {
                        $commission = User::where('id', $parent->fk_parent_id)->first();
                        $wallet = new Wallet;
                        $wallet->balance = $walletAmount['balance']+(((float)$profit * $commission->comission) / 100);
                        $wallet->fk_user_id = $parent->fk_parent_id;
                        $wallet->transection = 'credit';
                        $wallet->amount = ((float)$profit * $commission->comission) / 100;
                        $wallet->type = 'referral';
                        $wallet->status = 'success';
                        $wallet->save();
                        $store = Bidding::where("fk_user_id", $g->id)->update([
                            "comission"=>$wallet->id
                        ]);
                    }
                    
                }
                
            }
        }
        return "true";
    }
}
