<?php

namespace Modules\MigraineDiary\App\Http\Requests\Concerns;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Normalizes optional migraine attack collections before request validation.
 *
 * Provides empty arrays for omitted symptom, medication, and trigger fields so
 * downstream validation and DTO mapping can consistently handle collection input.
 *
 * @mixin FormRequest
 */
trait PreparesAttackInput
{
    /**
     * Prepare optional attack collections for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'symptoms' => $this->symptoms ?: [],
            'userSymptoms' => $this->userSymptoms ?: [],
            'userSymptomsNew' => $this->userSymptomsNew ?: [],
            'meds' => $this->meds ?: [],
            'userMeds' => $this->userMeds ?: [],
            'userMedsNew' => $this->userMedsNew ?: [],
            'triggers' => $this->triggers ?: [],
            'userTriggers' => $this->userTriggers ?: [],
            'userTriggersNew' => $this->userTriggersNew ?: [],
        ]);
    }
}
