<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('bank:transfer {from} {to} {paise}', function ($from, $to, $paise) {
    if (!ctype_digit($paise) || (int) $paise === 0 || $from === $to) {
        $this->error('The amount or the accounts are wrong.');
        return 1;
    }
    $message = DB::transaction(function () use ($from, $to, $paise) {
        // always locked in the order of the keys, so that no deadlock occurs
        $accounts = DB::table('accounts')->whereIn('id', [$from, $to])
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        if ($accounts->count() !== 2) {
            return 'An account does not exist.';
        }
        if ($accounts[$from]->balance < (int) $paise) {
            return 'The balance is not sufficient.';
        }
        DB::table('accounts')->where('id', $from)->decrement('balance', (int) $paise);
        DB::table('accounts')->where('id', $to)->increment('balance', (int) $paise);
        return null;
    });
    if ($message !== null) {
        $this->error($message);
        return 1;
    }
    $this->info('Transferred');
    return 0;
});
