<?php

namespace App\Models\Scopes;

use App\Models\User;

trait UserScopes
{
    public function scopePhone($query, $phone)
    {
        $phone = str_replace(['+', ' '], '', $phone);

        return $query->where(function ($q) use ($phone) {
            $q->where('phone', 'like', '%' . $phone . '%');
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopeExactEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    public function scopeCity($query, $name)
    {
        $name = explode(',', $name);

        return $query->where(function ($q) use ($name) {
            foreach ($name as $kn => $vn) {
                if ($kn == 0) {
                    $q->where('city', 'like', '%' . $vn . '%');
                } else {
                    $q->orWhere('city', 'like', '%' . $vn . '%');
                }
            }
        });
    }

    public function scopeAddress($query, $name)
    {
        $name = explode(',', $name);

        return $query->where(function ($q) use ($name) {
            foreach ($name as $kn => $vn) {
                if ($kn == 0) {
                    $q->where('address', 'like', '%' . $vn . '%')
                    ->orWhereHas('userExtra', function ($u) use ($vn) {
                        $u->where('residence_address', 'like', '%' . $vn . '%');
                    });
                } else {
                    $q->orWhere('address', 'like', '%' . $vn . '%')
                    ->orWhereHas('userExtra', function ($u) use ($vn) {
                        $u->where('residence_address', 'like', '%' . $vn . '%');
                    });
                }
            }
        });
    }

    public function scopeName($query, $name)
    {
        return $query->where(function ($q) use ($name) {
            $user_name = explode(' ', $name);

            $first_name = $user_name[0];
            if (count($user_name) > 1) {
                $last_name = $user_name[count($user_name) - 1];
            }

            $q->where('first_name', 'like', '%' . $first_name . '%');
            if (!empty($last_name)) {
                $q->where('last_name', 'like', '%' . $last_name . '%');
            } else {
                $q->orWhere('last_name', 'like', '%' . $first_name . '%');
            }
        });
    }

    public function scopeExactName($query, $name)
    {
        return $query->where(function ($q) use ($name) {
            $user_name = explode(' ', $name);

            $first_name = $user_name[0];
            if (count($user_name) > 1) {
                $last_name = $user_name[count($user_name) - 1];
            }

            $q->where('first_name', $first_name);
            if (!empty($last_name)) {
                $q->where('last_name', $last_name);
            } else {
                $q->orWhere('last_name', $first_name);
            }
        });
    }

    public function scopeRoleId($query, $role)
    {
        return $query->where('role_id', $role);
    }

    public function scopeRolesId($query, $role)
    {
        return $query->whereIn('role_id', $role);
    }

    public function scopeTicketSubject($query, $subject)
    {
        return $query->whereHas('tickets.subject', function ($t) use ($subject) {
            $t->where('subject_id', $subject);
        });
    }

    public function scopeTicketOrder($query, $order)
    {
        return $query->whereHas('tickets', function ($t) use ($order) {
            $t->orderBy('created_at', $order);
        });
    }

    public function scopeRegulation($query, $aff_ids)
    {
        return $query->whereHas('application.affiliateWebsite.regulationEntity', function ($a) use ($aff_ids) {
            $a->whereIn('id', (array) $aff_ids);
        });
    }

    public function scopeCreatedTo($query, $to)
    {
        return $query->whereHas('tickets', function ($t) use ($to) {
            $t->whereDate('created_at', '<=', $to)->orWhereDate('updated_at', '>=', $to);
        });
    }

    public function scopeCountry($query, $id)
    {
        return $query->whereHas('country', function ($c) use ($id) {
            $c->whereIn('id', $id);
        });
    }

    public function scopeCountryName($query, $name)
    {
        return $query->whereHas('country', function ($c) use ($name) {
            $c->where('name', $name);
        });
    }

    public function scopeStatus($query, $status)
    {
        return $query->whereHas('tickets', function ($c) use ($status) {
            if ($status == '1') {
                $c->where('status', '1');
            } else {
                $c->where('status', '!=', '1');
            }
        });
    }

    public function scopeIsNotAnonymous($query)
    {
        return $query->where(function ($q) {
            $q->where('first_name', '!=', 'client');
        });
    }

    public function scopeIsTest($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($q) {
                foreach (User::$test_keywords as $keyword) {
                    $q->orWhere('first_name', 'like', '%' . $keyword . '%')
                        ->orWhere('last_name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%');
                }
            });
        });
    }
}
