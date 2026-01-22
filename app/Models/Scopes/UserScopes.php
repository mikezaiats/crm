<?php

namespace App\Models\Scopes;

use App\Models\User;
use App\Models\UserLoginLog;
use Illuminate\Database\Eloquent\Builder;

trait UserScopes
{
    public function scopePhone(Builder $query, ?string $phone): Builder
    {
        $phone = (string) $phone;
        $phone = trim(str_replace(['+', ' '], '', $phone));

        if ($phone === '') {
            return $query;
        }

        return $query->where('phone', 'like', "%{$phone}%");
    }

    public function scopeEmail(Builder $query, ?string $email): Builder
    {
        $email = trim((string) $email);

        if ($email === '') {
            return $query;
        }

        return $query->where('email', 'like', "%{$email}%");
    }

    public function scopeExactEmail(Builder $query, ?string $email): Builder
    {
        $email = trim((string) $email);

        if ($email === '') {
            return $query;
        }

        return $query->where('email', $email);
    }

    public function scopeCity(Builder $query, ?string $value): Builder
    {
        $parts = $this->splitCommaSeparated($value);

        if (empty($parts)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($parts) {
            foreach ($parts as $part) {
                $q->orWhere('city', 'like', "%{$part}%");
            }
        });
    }

    public function scopeAddress(Builder $query, ?string $value): Builder
    {
        $parts = $this->splitCommaSeparated($value);

        if (empty($parts)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($parts) {
            foreach ($parts as $part) {
                $q->orWhere('address', 'like', "%{$part}%")
                  ->orWhereHas('userExtra', function (Builder $u) use ($part) {
                      $u->where('residence_address', 'like', "%{$part}%");
                  });
            }
        });
    }

    public function scopeName(Builder $query, ?string $name): Builder
    {
        [$firstName, $lastName] = $this->splitFullName($name);

        if ($firstName === null) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($firstName, $lastName) {
            $q->where('first_name', 'like', "%{$firstName}%");

            if ($lastName !== null) {
                $q->where('last_name', 'like', "%{$lastName}%");
            } else {
                // If only one word provided, match it against last name too
                $q->orWhere('last_name', 'like', "%{$firstName}%");
            }
        });
    }

    public function scopeExactName(Builder $query, ?string $name): Builder
    {
        [$firstName, $lastName] = $this->splitFullName($name);

        if ($firstName === null) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($firstName, $lastName) {
            $q->where('first_name', $firstName);

            if ($lastName !== null) {
                $q->where('last_name', $lastName);
            } else {
                $q->orWhere('last_name', $firstName);
            }
        });
    }

    public function scopeRoleId(Builder $query, int|string|null $roleId): Builder
    {
        if ($roleId === null || $roleId === '') {
            return $query;
        }

        return $query->where('role_id', $roleId);
    }

    public function scopeTicketSubject(Builder $query, int|string|null $subjectId): Builder
    {
        if ($subjectId === null || $subjectId === '') {
            return $query;
        }

        return $query->whereHas('tickets', function (Builder $t) use ($subjectId) {
            $t->where('subject_id', $subjectId);
        });
    }

    public function scopeTicketOrder($query, $order)
    {
        return $query->whereHas('tickets', function ($t) use ($order) {
            $t->orderBy('created_at', $order);
        });
    }

    public function scopeRegulation(Builder $query, array|int|string|null $ids): Builder
    {
        $ids = (array) $ids;
        $ids = array_values(array_filter($ids, fn ($v) => $v !== null && $v !== ''));

        if (empty($ids)) {
            return $query;
        }

        return $query->whereHas('application.affiliateWebsite.regulationEntity', function (Builder $a) use ($ids) {
            $a->whereIn('id', $ids);
        });
    }

    public function scopeCreatedTo(Builder $query, ?string $toDate): Builder
    {
        $toDate = trim((string) $toDate);

        if ($toDate === '') {
            return $query;
        }

        // "Created to" usually means created_at <= date
        return $query->whereHas('tickets', function (Builder $t) use ($toDate) {
            $t->whereDate('created_at', '<=', $toDate);
        });
    }

    public function scopeCountry(Builder $query, array|int|string|null $ids): Builder
    {
        $ids = (array) $ids;
        $ids = array_values(array_filter($ids, fn ($v) => $v !== null && $v !== ''));

        if (empty($ids)) {
            return $query;
        }

        return $query->whereHas('country', function (Builder $c) use ($ids) {
            $c->whereIn('id', $ids);
        });
    }

    public function scopeCountryName(Builder $query, ?string $name): Builder
    {
        $name = trim((string) $name);

        if ($name === '') {
            return $query;
        }

        return $query->whereHas('country', function (Builder $c) use ($name) {
            $c->where('name', $name);
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        $status = trim((string) $status);

        if ($status === '') {
            return $query;
        }

        return $query->whereHas('tickets', function (Builder $t) use ($status) {
            if ($status === '1') {
                $t->where('status', '1');
            } else {
                $t->where('status', '!=', '1');
            }
        });
    }

    public function scopeIsNotAnonymous(Builder $query): Builder
    {
        return $query->where('first_name', '!=', 'client');
    }

    public function scopeIsTest(Builder $query): Builder
    {
        $keywords = User::$test_keywords;

        if (empty($keywords)) {
            return $query;
        }

        $localIps = array_keys(UserLoginLog::$local_ip_address_lookup);

        return $query
            // 1) IP condition (same as isTest)
            ->where(function (Builder $q) use ($localIps) {
                $q->whereDoesntHave('latestLoginLog') // no log => allowed to continue
                    ->orWhereHas('latestLoginLog', function (Builder $l) use ($localIps) {
                        $l->whereNull('ip_address')->orWhereIn('ip_address', $localIps);
                    });
            })
            // 2) Keyword condition
            ->where(function (Builder $q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $like = "%{$keyword}%";

                    // Use LOWER() to match your strtolower() behavior
                    $q->orWhereRaw('LOWER(first_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(last_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                }
            });
    }

    private function splitCommaSeparated(?string $value): array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return [];
        }

        $parts = array_map('trim', explode(',', $value));
        $parts = array_values(array_filter($parts, fn ($v) => $v !== ''));

        return $parts;
    }

    private function splitFullName(?string $name): array
    {
        $name = trim((string) $name);

        if ($name === '') {
            return [null, null];
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        $parts = array_values(array_filter($parts, fn ($v) => $v !== ''));

        if (empty($parts)) {
            return [null, null];
        }

        $first = $parts[0];
        $last = count($parts) > 1 ? $parts[count($parts) - 1] : null;

        return [$first, $last];
    }
}
