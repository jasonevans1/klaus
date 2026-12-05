<?php

declare(strict_types=1);

use App\Enums\RecipientGroup;
use App\Models\Recipient;
use Carbon\CarbonImmutable;

it('mass assigns every fillable attribute', function () {
    $r = new Recipient([
        'group' => RecipientGroup::cases()[0],
        'name' => 'Ann',
        'is_shared' => true,
        'birthday_month' => 3,
        'birthday_day' => 4,
        'birthday_year' => 1990,
        'interests' => 'chess',
    ]);

    expect($r->group)->toBe(RecipientGroup::cases()[0])
        ->and($r->name)->toBe('Ann')
        ->and($r->is_shared)->toBeTrue()
        ->and($r->birthday_month)->toBe(3)
        ->and($r->birthday_day)->toBe(4)
        ->and($r->birthday_year)->toBe(1990)
        ->and($r->interests)->toBe('chess');
});

it('returns a day label only when month and day are both set', function () {
    expect((new Recipient(['birthday_month' => 3, 'birthday_day' => 4]))->birthdayDayLabel())->toBe('Mar 4')
        ->and((new Recipient(['birthday_month' => 3]))->birthdayDayLabel())->toBeNull()
        ->and((new Recipient(['birthday_day' => 4]))->birthdayDayLabel())->toBeNull();
});

it('builds the birthday label with optional year', function () {
    expect((new Recipient)->birthdayLabel())->toBeNull()
        ->and((new Recipient(['birthday_month' => 3, 'birthday_day' => 4]))->birthdayLabel())->toBe('Mar 4')
        ->and((new Recipient(['birthday_month' => 3, 'birthday_day' => 4, 'birthday_year' => 1990]))->birthdayLabel())->toBe('Mar 4, 1990');
});

it('computes the next birthday', function () {
    $today = CarbonImmutable::create(2025, 6, 15);

    expect((new Recipient)->nextBirthday($today))->toBeNull()
        ->and((new Recipient(['birthday_month' => 7, 'birthday_day' => 1]))->nextBirthday($today)->toDateString())->toBe('2025-07-01')
        ->and((new Recipient(['birthday_month' => 6, 'birthday_day' => 15]))->nextBirthday($today)->toDateString())->toBe('2025-06-15')
        ->and((new Recipient(['birthday_month' => 1, 'birthday_day' => 2]))->nextBirthday($today)->toDateString())->toBe('2026-01-02');
});

it('moves a Feb 29 birthday to Feb 28 in non-leap years', function () {
    $r = new Recipient(['birthday_month' => 2, 'birthday_day' => 29]);

    expect($r->nextBirthday(CarbonImmutable::create(2025, 1, 1))->toDateString())->toBe('2025-02-28')
        ->and($r->nextBirthday(CarbonImmutable::create(2024, 1, 1))->toDateString())->toBe('2024-02-29');
});

it('has no birthday label when only a year is set', function () {
    expect((new Recipient(['birthday_year' => 1990]))->birthdayLabel())->toBeNull();
});
