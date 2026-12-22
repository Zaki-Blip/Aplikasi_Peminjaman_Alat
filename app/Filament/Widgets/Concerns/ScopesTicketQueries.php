<?php

namespace App\Filament\Widgets\Concerns;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait ScopesTicketQueries
{
    /**
     * Super admin dan staf melihat seluruh transaksi; pengguna lain hanya miliknya.
     */
    protected function canViewAllTickets(): bool
    {
        return (bool) Auth::user()?->hasAnyRole(['super_admin', 'staff']);
    }

    protected function scopedTickets(): Builder
    {
        return Ticket::query()
            ->when(
                ! $this->canViewAllTickets(),
                fn (Builder $query): Builder => $query->where('user_id', Auth::id()),
            );
    }
}
