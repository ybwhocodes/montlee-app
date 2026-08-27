<?php

namespace Tests\Unit;

use App\Enums\BatchStatusEnum;
use App\Enums\FeedingSessionEnum;
use App\Enums\PondStatusEnum;
use App\Enums\UserRoleEnum;
use Tests\TestCase;

class EnumTest extends TestCase
{
    public function test_pond_status_enum_values(): void
    {
        $this->assertEquals('EMPTY', PondStatusEnum::EMPTY->value);
        $this->assertEquals('ACTIVE', PondStatusEnum::ACTIVE->value);
        $this->assertEquals('MAINTENANCE', PondStatusEnum::MAINTENANCE->value);
        $this->assertEquals('BROKEN', PondStatusEnum::BROKEN->value);
    }

    public function test_batch_status_enum_values(): void
    {
        $this->assertEquals('PREPARATION', BatchStatusEnum::PREPARATION->value);
        $this->assertEquals('ACTIVE', BatchStatusEnum::ACTIVE->value);
        $this->assertEquals('HARVEST_PARTIAL', BatchStatusEnum::HARVEST_PARTIAL->value);
        $this->assertEquals('HARVEST_COMPLETED', BatchStatusEnum::HARVEST_COMPLETED->value);
        $this->assertEquals('CANCELLED', BatchStatusEnum::CANCELLED->value);
    }

    public function test_user_role_enum_values(): void
    {
        $this->assertEquals('Owner', UserRoleEnum::OWNER->value);
        $this->assertEquals('Supervisor', UserRoleEnum::SUPERVISOR->value);
        $this->assertEquals('Petugas', UserRoleEnum::PETUGAS->value);
    }

    public function test_feeding_session_enum_values(): void
    {
        $this->assertEquals('MORNING', FeedingSessionEnum::MORNING->value);
        $this->assertEquals('AFTERNOON', FeedingSessionEnum::AFTERNOON->value);
        $this->assertEquals('EVENING', FeedingSessionEnum::EVENING->value);
        $this->assertEquals('NIGHT', FeedingSessionEnum::NIGHT->value);
    }
}
