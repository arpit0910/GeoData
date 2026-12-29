<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Throwable;

class PublicExplorer
{
    public function data(bool $markets = true): array
    {
        $cases = config('public_examples');
        [$indices, $funds] = $markets
            ? Cache::remember('public.explorer.v2.'.app()->environment(), 60, fn () => $this->marketExamples())
            : [[], []];

        $items = [
            'Location' => [$cases['pincode-address']['path'],$cases['pincode-address']['samples'],'Fill in the city and state at checkout.'],
            'Banking' => [$cases['banking-currency']['path'],$cases['banking-currency']['samples'],'Confirm a branch before saving a beneficiary.'],
            'Stocks' => ['indices/snapshot', $indices, 'Compare the trading range with the closing level.'],
            'Funds' => ['mf/list?search=', $funds, 'Show a scheme’s NAV alongside its publication date.'],
        ];
        $contracts = [];
        foreach ($items as $name=>[$prefix,$samples]) {
            if (!$samples) continue;
            $contracts[$name] = ['path'=>$prefix,'samples'=>$samples,'label'=>$name.' sample'];
        }

        return compact('items', 'contracts');
    }

    private function marketExamples(): array
    {
        $indices = $funds = [];
        try {
            foreach (app(IndexService::class)->getSnapshot(null, ['NIFTY_50', 'NIFTY_BANK']) as $index) {
                if (in_array($index['code'], ['NIFTY_50','NIFTY_BANK']) && isset($index['close'], $index['updated_at'])) {
                    $indices[$index['code']] = [array_intersect_key($index,array_flip(['code','name','open','high','low','close','change_percent','updated_at']))];
                }
            }
        } catch (Throwable $error) {
            report($error);
        }

        try {
            $rows = \Illuminate\Support\Facades\DB::table('mutual_funds as m')
                ->join('mutual_fund_prices as p','m.isin','=','p.isin')
                ->where('m.is_active',1)->whereNotNull('p.nav_date')->whereNotNull('p.nav')->orderByDesc('p.nav_date')->limit(40)
                ->get(['m.isin','m.scheme_name','p.nav','p.nav_date']);
            foreach ($rows->unique('scheme_name')->take(2) as $row) {
                $funds[$row->isin] = [(array) $row];
            }
        } catch (Throwable $error) {
            report($error);
        }

        return [$indices, $funds];
    }
}
