<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountCategoryPeerDisclosure extends Model
{
    protected $table = 'account_category_peer_disclosures';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'account_id',
        'type',
        'peer_name',
        'peer_key',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
