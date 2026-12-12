<?php

namespace Modules\MigraineDiary\App\Actions\User;

use Modules\MigraineDiary\App\Data\CreateAttackData;
use Modules\MigraineDiary\App\Models\Attack;
use Modules\MigraineDiary\App\Services\AttackService;
use Throwable;

/**
 * Application action that persists a new migraine attack for the given user.
 */
readonly class CreateAttackAction
{
    public function __construct(
        private AttackService $attackService,
    ) {
    }

    /**
     * @param  CreateAttackData  $data  Validated input for the new attack.
     * @param  int  $userId  Owner user identifier.
     *
     * @return Attack Persisted attack as returned by the service layer.
     *
     * @throws Throwable
     */
    public function execute(CreateAttackData $data, int $userId): Attack
    {
        return $this->attackService->createAttack(
            $data->toServiceArray(),
            $userId
        );
    }
}
