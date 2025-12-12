<?php

use App\Models\Emplyer;
use App\Models\Job;

it('belongs to an emplyer', function () {
    $employer = Emplyer::factory()->create();
    $job = Job::factory()->create([
        'emplyer_id' => $employer->id,
    ]);

    expect($job->emplyer->is($employer))->toBeTrue();
});


it('can have tags', function() {
    $job = Job::factory()->create();

    $job->tag('Frontend');

    expect($job->tags)->toHaveCount(1);
});