<?php

namespace App\Http\Requests\Api\V1\Concerns;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\DB;

trait ValidatesProductPayload
{
    protected function validateProductRelations(Validator $validator, ?object $existing = null): void
    {
        $data = $this->all();
        $categoryId = array_key_exists('category_id', $data)
            ? (int) $data['category_id']
            : (int) ($existing->type_id ?? 0);
        $subcategoryId = array_key_exists('subcategory_id', $data)
            ? (int) $data['subcategory_id']
            : (int) ($existing->subcategories ?? 0);

        if ($categoryId <= 0 || $subcategoryId <= 0) {
            return;
        }

        $subcategory = DB::table('subcategories')->where('id', $subcategoryId)->first();
        if (!$subcategory || (int) $subcategory->category_id !== $categoryId) {
            $validator->errors()->add('subcategory_id', 'Выберите подкатегорию, относящуюся к указанной категории.');
            return;
        }

        $parentChanged = $existing !== null
            && (array_key_exists('category_id', $data) || array_key_exists('subcategory_id', $data));
        $typeProvided = array_key_exists('type_id', $data);

        if ($typeProvided) {
            $typeId = (int) ($data['type_id'] ?? 0);
        } elseif ($parentChanged) {
            $typeId = 0;
        } else {
            $typeId = (int) ($existing->types ?? 0);
        }

        if ($typeId > 0) {
            $type = DB::table('product_types')->where('id', $typeId)->first();
            if (!$type || (int) $type->subcategory_id !== $subcategoryId) {
                $validator->errors()->add('type_id', 'Выберите тип товара, относящийся к указанной подкатегории, или передайте type_id = 0.');
            }
        }
    }

    protected function validateProductAttributesPayload(Validator $validator): void
    {
        $data = $this->all();
        $characteristicKeys = [];
        $variantKeys = [];

        if (array_key_exists('characteristics', $data) && $data['characteristics'] !== null) {
            if (!is_array($data['characteristics'])) {
                $validator->errors()->add('characteristics', 'Характеристики должны быть объектом вида {"Название": "значение"}.');
            } else {
                foreach ($data['characteristics'] as $key => $value) {
                    $keyString = trim((string) $key);
                    if ($keyString === '' || mb_strlen($keyString) > 100) {
                        $validator->errors()->add('characteristics', 'Название характеристики должно быть непустой строкой до 100 символов.');
                        continue;
                    }
                    $characteristicKeys[$keyString] = true;
                    if (!is_scalar($value) || (is_string($value) && trim($value) === '')) {
                        $validator->errors()->add('characteristics.' . $keyString, 'Значение характеристики должно быть непустой строкой или числом.');
                    } elseif (is_string($value) && mb_strlen(trim($value)) > 500) {
                        $validator->errors()->add('characteristics.' . $keyString, 'Значение характеристики не должно превышать 500 символов.');
                    }
                }
            }
        }

        if (array_key_exists('variants', $data) && $data['variants'] !== null) {
            if (!is_array($data['variants'])) {
                $validator->errors()->add('variants', 'Выборочные параметры должны быть объектом вида {"Название": ["Вариант 1", "Вариант 2"]}.');
            } else {
                foreach ($data['variants'] as $key => $options) {
                    $keyString = trim((string) $key);
                    if ($keyString === '' || mb_strlen($keyString) > 100) {
                        $validator->errors()->add('variants', 'Название выборочного параметра должно быть непустой строкой до 100 символов.');
                        continue;
                    }
                    $variantKeys[$keyString] = true;
                    if (!is_array($options)) {
                        $validator->errors()->add('variants.' . $keyString, 'Список вариантов должен быть массивом строк.');
                        continue;
                    }
                    if ($options === []) {
                        continue;
                    }
                    if (count($options) > 50) {
                        $validator->errors()->add('variants.' . $keyString, 'Для одного параметра можно указать не более 50 вариантов.');
                    }
                    foreach ($options as $option) {
                        if (!is_scalar($option) || trim((string) $option) === '') {
                            $validator->errors()->add('variants.' . $keyString, 'Каждый вариант должен быть непустой строкой.');
                            break;
                        }
                        if (mb_strlen(trim((string) $option)) > 100) {
                            $validator->errors()->add('variants.' . $keyString, 'Вариант не должен превышать 100 символов.');
                            break;
                        }
                    }
                }
            }
        }

        if (array_key_exists('attributes', $data) && $data['attributes'] !== null) {
            if (!is_array($data['attributes'])) {
                $validator->errors()->add('attributes', 'Атрибуты должны быть объектом.');
            } else {
                foreach ($data['attributes'] as $key => $value) {
                    $keyString = trim((string) $key);
                    if ($keyString === '' || mb_strlen($keyString) > 100) {
                        $validator->errors()->add('attributes', 'Название атрибута должно быть непустой строкой до 100 символов.');
                        continue;
                    }
                    if (is_array($value)) {
                        $variantKeys[$keyString] = true;
                        if ($value === []) {
                            continue;
                        }
                        if (count($value) > 50) {
                            $validator->errors()->add('attributes.' . $keyString, 'Для одного параметра можно указать не более 50 вариантов.');
                        }
                        foreach ($value as $option) {
                            if (!is_scalar($option) || trim((string) $option) === '') {
                                $validator->errors()->add('attributes.' . $keyString, 'Каждый вариант должен быть непустой строкой.');
                                break;
                            }
                        }
                    } else {
                        $characteristicKeys[$keyString] = true;
                        if (!is_scalar($value) || (is_string($value) && trim($value) === '')) {
                            $validator->errors()->add('attributes.' . $keyString, 'Значение атрибута должно быть непустой строкой или числом.');
                        }
                    }
                }
            }
        }

        $intersection = array_intersect_key($characteristicKeys, $variantKeys);
        if ($intersection !== []) {
            $validator->errors()->add('variants', 'Ключи выборочных параметров не должны совпадать с ключами характеристик.');
        }
    }
}
