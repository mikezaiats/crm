<?php

function inputValue($key, $object = null, $attribute = null, $attribute_key = null)
{
    return request()->old($key) !== null ? request()->old($key) :
    (is_object($object) ? ($object->$key ? $object->$key :
        ($attribute !== null && $attribute_key == null ? ($object->$attribute ? $object->$attribute : null)
            : ($object->$attribute[$attribute_key] ?? null))) : null);
}

function selected($key, $match, $object = null, $attribute = null)
{
    $result = '';
    if (request()->old($key) !== null && request()->old($key) == $match) {
        $result = 'selected';
    } elseif (request()->old($key) === null) {
        if ($attribute === null && is_object($object) && $object->$key !== null && $object->$key == $match) {
            $result = 'selected';
        } elseif ($attribute !== null) {
            if (is_object($object) && $object->$attribute !== null && $object->$attribute == $match) {
                $result = 'selected';
            }
        }
    }

    return $result;
}

function checked($key, $match, $object = null, $attribute = null, $isCheckedByDefault = false)
{ //V.2
    $result = '';

    if (request()->old($key) !== null) {
        $value = request()->old($key);
    } elseif (is_object($object) && $object->$key !== null && $attribute === null) {
        $value = $object->$key;
    } elseif (is_object($object) && $object->$attribute !== null) {
        $value = $object->$attribute;
    } else {
        return;
    }

    if ($value == $match) {
        $result = 'checked';
    }

    if (empty(request()->old($key)) && $isCheckedByDefault) {
        $result = 'checked';
    }

    return $result;
}

/**
 * @throws Exception
 */
function checkedForGroup($key, $match, $object = null, $attribute = null, $isCheckedByDefault = false): ?string
{
    $result = null;
    if (!is_array(request()->old($key)) && !empty(request()->old($key))) {
        throw new Exception('Must By Used In Groups Only');
    }

    if (request()->old($key) !== null) {
        if (in_array($match, request()->old($key))) {
            $result = 'checked';
        }
    } elseif (is_object($object) && $object->$attribute !== null) {
        if (is_array($object->$attribute)) {
            $result = in_array($match, $object->$attribute) ? 'checked' : '';
        } else {
            $result = $object->$attribute == $match ? 'checked' : null;
        }
    }
    if (empty(request()->old($key)) && $object == null && $isCheckedByDefault) {
        $result = 'checked';
    }

    return $result;
}
