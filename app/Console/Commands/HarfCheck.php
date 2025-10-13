<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\models\Wallet;
class HarfCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'harf:check';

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
    public function handle()
    {
        $check = Wallet::whereIn('type', ['harf', 'lucky7'])->where('transection', 'debit')->whereBetween('created_at', [now()->subMinutes(2), now()])->get();
        
        foreach($check as $c)
        {
            if($c->type == "harf")
            {
                $client = new \GuzzleHttp\Client();
                $endpoint = "http://172.105.38.244:84/api/v1/bedding/".$c->id."?partner_id=8";
                $response = $client->request('GET', $endpoint);
                $statusCode = $response->getStatusCode();
                $content = $response->getBody();
                $data = json_decode($response->getBody(), true);
                
                if(!$data['success'])
                {
                    $c->delete();
                }
            }else{
                $client = new \GuzzleHttp\Client();
                $endpoint = "http://45.79.125.243:82/api/v1/bedding/".$c->id."?partner_id=1";
                $response = $client->request('GET', $endpoint);
                $statusCode = $response->getStatusCode();
                $content = $response->getBody();
                $data = json_decode($response->getBody(), true);
                
                if(!isset($data['success']))
                {
                    $c->delete();
                }
            }
        }
    }
}
