<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BaseFormRequest extends FormRequest
{
    /**
     * Automatically applies the ignore() ID to unique rules if an ID exists in the route.
     * 
     * @param array $rules The raw rules from the model
     * @param string $routeParamName The name of the parameter in the route (e.g., 'id' or 'panel')
     * @param string $connection The database table name
     * @return array
     */
    protected function applyUniqueIgnore(array $rules, $routeParamName = 'id')
    {
        $id = $this->route($routeParamName);

        // If no ID is found in route, it's a "Create" request, return rules as is.
        if (!$id) {
            return $rules;
        }

        foreach ($rules as $field => &$fieldRules) {
            // Ensure fieldRules is an array
            if (is_string($fieldRules)) {
                $fieldRules = explode('|', $fieldRules);
            }

            foreach ($fieldRules as &$rule) {
                // Detect unique rule and inject ignore() for updates
                if (strpos($rule, 'unique:') === 0 && $panelId) {
                    // Parse table and column from unique rule
                    preg_match('/unique:([^,]+),([^,]+)/', $rule, $matches);
                    if ($matches) {
                        $table = $matches[1];
                        $column = $matches[2];
                        $rule = \Illuminate\Validation\Rule::unique($table, $column)
                            ->ignore($panelId)
                            ->whereNull('deleted_at');
                    }
                }
            }
            
            // foreach ($fieldRules as &$rule) {
            //     // Check if the rule is a 'unique' string rule
            //     if (is_string($rule) && str_starts_with($rule, 'unique:')) {
            //         $params = explode(':', $rule)[1];
            //         $parts = explode(',', $params);

            //         $table = $parts[0];
            //         $column = $parts[1] ?? $field;

            //         // Reconstruct as a Fluent Rule to include ignore and soft delete check
            //         $rule = Rule::unique($table, $column)
            //             ->ignore($id)
            //             ->whereNull('deleted_at');
            //     }
            // }
        }

        return $rules;
    }
}
