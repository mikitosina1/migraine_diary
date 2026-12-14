<?php

namespace Modules\MigraineDiary\App\Actions\User;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\MigraineDiary\App\Models\Attack;
use Modules\MigraineDiary\App\Repositories\AttackRepository;

/**
 * Retrieves a user's attacks for a calendar month.
 */
readonly class CalendarAttacksAction
{
    public function __construct(
        private AttackRepository $attacks,
    ) {
    }

    /**
     * @return Collection<int, Attack>
     */
    public function execute(int $userId, string $month): Collection
    {
        $date = Carbon::createFromFormat('Y-m', $month);

        return $this->attacks->getUserAttacksForPeriod(
            $userId,
            $date->copy()->startOfMonth(),
            $date->copy()->endOfMonth(),
        );
    }
}
