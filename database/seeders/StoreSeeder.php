<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Actions\RegisterStore;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $firstUser = User::firstOrFail();
        RegisterStore::handle($firstUser);
    }
}
