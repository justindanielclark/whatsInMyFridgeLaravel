$user = App\Models\User::first();
//$store = App\Models\Store::create(['owner_id' => $user->id, 'name' => 'Test Store']);
$ownedStores = $user->ownsStores();
print_r($ownedStores['data']->toArray());