<?php

declare(strict_types=1);

use App\Http\Components\AuthRegisterIndividual;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses()->group('auth', 'registration', 'individual', 'validation');

describe('Individual Registration Validation', function () {
    // first_name
    test('first_name is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', '')
            ->call('submit')
            ->assertHasErrors(['first_name' => 'required']);
    });

    test('first_name must contain only letters and spaces', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', fake()->numerify('John###'))
            ->call('submit')
            ->assertHasErrors(['first_name']);
    });

    test('first_name cannot exceed 50 characters', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', fake()->regexify('[A-Za-z]{51}'))
            ->call('submit')
            ->assertHasErrors(['first_name' => 'max']);
    });

    test('first_name accepts valid name with letters and spaces', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', fake()->regexify('[A-Z][a-z]{5}'))
            ->call('submit')
            ->assertHasNoErrors(['first_name']);
    });

    // last_name
    test('last_name is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('last_name', '')
            ->call('submit')
            ->assertHasErrors(['last_name' => 'required']);
    });

    test('last_name must contain only letters and spaces', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('last_name', fake()->numerify('Doe@###'))
            ->call('submit')
            ->assertHasErrors(['last_name']);
    });

    test('last_name cannot exceed 50 characters', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('last_name', fake()->regexify('[A-Za-z]{51}'))
            ->call('submit')
            ->assertHasErrors(['last_name' => 'max']);
    });

    test('last_name accepts valid name with letters and spaces', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('last_name', fake()->regexify('[A-Z][a-z]{5}'))
            ->call('submit')
            ->assertHasNoErrors(['last_name']);
    });

    // email
    test('email is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', '')
            ->call('submit')
            ->assertHasErrors(['email' => 'required']);
    });

    test('email must be valid email format', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', fake()->word())
            ->call('submit')
            ->assertHasErrors(['email']);
    });

    test('email cannot exceed 100 characters', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', fake()->regexify('[a-z]{95}') . '@gmail.com')
            ->call('submit')
            ->assertHasErrors(['email' => 'max']);
    });

    test('email must be unique among active users', function () {
        $existingEmail = fake()->unique()->userName() . '@gmail.com';
        User::factory()->create(['email' => $existingEmail]);

        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', $existingEmail)
            ->call('submit')
            ->assertHasErrors(['email' => 'unique']);
    });

    test('email allows reusing soft-deleted user email', function () {
        $deletedEmail = fake()->unique()->userName() . '@gmail.com';
        User::factory()->create(['email' => $deletedEmail]);
        DB::table('users')->where('email', $deletedEmail)->update(['deleted_at' => now()]);

        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', $deletedEmail)
            ->call('submit')
            ->assertHasNoErrors(['email']);
    });

    test('email rejects plus character (ValidEmail rule)', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', fake()->userName() . '+alias@gmail.com')
            ->call('submit')
            ->assertHasErrors(['email']);
    });

    test('email accepts valid unique email', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('email', fake()->unique()->userName() . '@gmail.com')
            ->call('submit')
            ->assertHasNoErrors(['email']);
    });

    // country
    test('country is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('country', '')
            ->call('submit')
            ->assertHasErrors(['country' => 'required']);
    });

    test('country must exist in countries table', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('country', fake()->numberBetween(90000, 99999))
            ->call('submit')
            ->assertHasErrors(['country']);
    });

    test('country accepts valid country', function () {
        $country = Country::query()->whereNull('deleted_at')->inRandomOrder()->first();

        Livewire::test(AuthRegisterIndividual::class)
            ->set('country', $country->id)
            ->call('submit')
            ->assertHasNoErrors(['country']);
    });

    // citizenship
    test('citizenship is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('citizenship', '')
            ->call('submit')
            ->assertHasErrors(['citizenship' => 'required']);
    });

    test('citizenship must exist in countries table', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('citizenship', fake()->numberBetween(90000, 99999))
            ->call('submit')
            ->assertHasErrors(['citizenship']);
    });

    test('citizenship accepts valid citizenship', function () {
        $country = Country::query()->whereNull('deleted_at')->inRandomOrder()->first();

        Livewire::test(AuthRegisterIndividual::class)
            ->set('citizenship', $country->id)
            ->call('submit')
            ->assertHasNoErrors(['citizenship']);
    });

    // post_code
    test('post_code is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', '')
            ->call('submit')
            ->assertHasErrors(['post_code' => 'required']);
    });

    test('post_code must match valid format', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', fake()->lexify('???'))
            ->call('submit')
            ->assertHasErrors(['post_code']);
    });

    test('post_code cannot exceed 5 digits', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', '+' . fake()->numerify('######'))
            ->call('submit')
            ->assertHasErrors(['post_code']);
    });

    test('post_code accepts valid format without plus', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', fake()->numerify('###'))
            ->call('submit')
            ->assertHasNoErrors(['post_code']);
    });

    test('post_code accepts valid format with plus', function () {
        $country = Country::query()->whereNull('deleted_at')->whereNotNull('phone_code')->inRandomOrder()->first();

        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', $country->phone_code)
            ->call('submit')
            ->assertHasNoErrors(['post_code']);
    });

    // phone
    test('phone is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('phone', '')
            ->call('submit')
            ->assertHasErrors(['phone' => 'required']);
    });

    test('phone must be at least 8 digits', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('phone', fake()->numerify('#######'))
            ->call('submit')
            ->assertHasErrors(['phone']);
    });

    test('phone cannot exceed 11 digits', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('phone', fake()->numerify('############'))
            ->call('submit')
            ->assertHasErrors(['phone']);
    });

    test('phone must contain only digits (UnsignedInteger rule)', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('phone', fake()->lexify('????') . fake()->numerify('####'))
            ->call('submit')
            ->assertHasErrors(['phone']);
    });

    test('phone rejects negative numbers (UnsignedInteger rule)', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('phone', '-' . fake()->numerify('########'))
            ->call('submit')
            ->assertHasErrors(['phone']);
    });

    test('phone must be unique among active users (UniquePhone rule)', function () {
        $country = Country::query()->whereNull('deleted_at')->whereNotNull('phone_code')->first();
        $phoneNumber = fake()->numerify('#########');

        $component = Livewire::test(AuthRegisterIndividual::class)
            ->set('first_name', fake()->regexify('[A-Z][a-z]{5}'))
            ->set('last_name', fake()->regexify('[A-Z][a-z]{5}'))
            ->set('email', fake()->unique()->userName() . '@gmail.com')
            ->set('country', $country->id)
            ->set('citizenship', $country->id)
            ->set('post_code', $country->phone_code)
            ->set('phone', $phoneNumber)
            ->set('password', 'Abcdef1!');

        if ($component->get('is_africa_entity')) {
            $component->set('unclaimed_assets_policy', true);
        }

        $component->call('submit')->assertHasNoErrors();

        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', $country->phone_code)
            ->set('phone', $phoneNumber)
            ->call('submit')
            ->assertHasErrors(['phone']);
    });

    test('phone allows reusing soft-deleted user phone', function () {
        $country = Country::query()->whereNull('deleted_at')->whereNotNull('phone_code')->first();
        $phoneNumber = fake()->numerify('#########');
        $fullPhone = $country->phone_code . '-' . $phoneNumber;

        User::factory()->create(['phone' => $fullPhone]);
        DB::table('users')->where('phone', $fullPhone)->update(['deleted_at' => now()]);

        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', $country->phone_code)
            ->set('phone', $phoneNumber)
            ->call('submit')
            ->assertHasNoErrors(['phone']);
    });

    test('phone accepts valid unique phone number', function () {
        $country = Country::query()->whereNull('deleted_at')->whereNotNull('phone_code')->inRandomOrder()->first();

        Livewire::test(AuthRegisterIndividual::class)
            ->set('post_code', $country->phone_code)
            ->set('phone', fake()->numerify('#########'))
            ->call('submit')
            ->assertHasNoErrors(['phone']);
    });

    // password
    test('password is required', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', '')
            ->call('submit')
            ->assertHasErrors(['password' => 'required']);
    });

    test('password must be at least 8 characters', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'Aa1!xyz')
            ->call('submit')
            ->assertHasErrors(['password']);
    });

    test('password must contain at least one uppercase letter', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'abcdefg1!')
            ->call('submit')
            ->assertHasErrors(['password']);
    });

    test('password must contain at least one lowercase letter', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'ABCDEFG1!')
            ->call('submit')
            ->assertHasErrors(['password']);
    });

    test('password must contain at least one digit', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'Abcdefgh!')
            ->call('submit')
            ->assertHasErrors(['password']);
    });

    test('password must contain at least one special character', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'Abcdefg12')
            ->call('submit')
            ->assertHasErrors(['password']);
    });

    test('password accepts password with all requirements met', function () {
        Livewire::test(AuthRegisterIndividual::class)
            ->set('password', 'Abcdef1!')
            ->call('submit')
            ->assertHasNoErrors(['password']);
    });
})->with('affiliates');
