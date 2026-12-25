<?php

namespace Tests\Unit;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Services\ProjectProfileService;
use Tests\TestCase;

class ProjectProfileServiceTest extends TestCase
{
    public function test_suggests_formal_when_external_customer(): void
    {
        $service = new ProjectProfileService;

        $this->assertSame(ProjectProfile::Formal, $service->suggest(['external_customer' => true]));
    }

    public function test_suggests_formal_when_contract(): void
    {
        $service = new ProjectProfileService;

        $this->assertSame(ProjectProfile::Formal, $service->suggest(['contract' => true]));
    }

    public function test_suggests_formal_when_criticality_high(): void
    {
        $service = new ProjectProfileService;

        $this->assertSame(ProjectProfile::Formal, $service->suggest(['criticality' => ProjectCriticality::High]));
    }

    public function test_suggests_lite_when_team_small_and_duration_short(): void
    {
        $service = new ProjectProfileService;

        $this->assertSame(ProjectProfile::Lite, $service->suggest(['team_size' => 2, 'duration_weeks' => 4]));
    }

    public function test_suggests_standard_otherwise(): void
    {
        $service = new ProjectProfileService;

        $this->assertSame(ProjectProfile::Standard, $service->suggest(['team_size' => 5, 'duration_weeks' => 10]));
    }
}
