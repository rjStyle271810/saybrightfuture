<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcfFieldGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'key',
        'description',
        'location_rules',
        'position',
        'style',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'location_rules' => 'array',
        'is_active' => 'boolean',
    ];

    public function fields()
    {
        return $this->hasMany(AcfField::class, 'field_group_id')->whereNull('parent_id')->orderBy('sort_order', 'asc');
    }

    public function allFields()
    {
        return $this->hasMany(AcfField::class, 'field_group_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Check if this field group matches the given entity (e.g. Page, Service, or Faq).
     */
    public function matchesEntity($entity, $postType = 'pages'): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if (empty($this->location_rules)) {
            return true;
        }

        $normalizedPostType = $postType;
        if ($entity instanceof \App\Models\Faq || in_array(strtolower((string) $postType), ['faq', 'faqs'])) {
            $normalizedPostType = 'faqs';
        }

        // Location rules is an array of rule groups (OR between groups, AND within group)
        foreach ($this->location_rules as $group) {
            $groupMatches = true;

            foreach ($group as $rule) {
                $param = $rule['param'] ?? '';
                $operator = $rule['operator'] ?? '==';
                $value = $rule['value'] ?? '';

                $actualValue = null;
                $expectedValue = $value;

                if ($param === 'page') {
                    $actualValue = is_numeric($value) ? ($entity->id ?? null) : ($entity->slug ?? null);
                } elseif ($param === 'template') {
                    $actualValue = $entity->template ?? null;
                } elseif ($param === 'post_type') {
                    $actualValue = $normalizedPostType;
                    $expectedValue = in_array(strtolower((string) $value), ['faq', 'faqs']) ? 'faqs' : $value;
                } elseif ($param === 'taxonomy') {
                    $isTaxonomyEntity = ($entity instanceof \App\Models\Term)
                        || (is_object($entity) && isset($entity->taxonomy))
                        || in_array(strtolower((string) $postType), ['taxonomy', 'category', 'tag']);

                    if (!$isTaxonomyEntity) {
                        if ($operator === '==') {
                            $groupMatches = false;
                            break;
                        }
                        continue;
                    }

                    $entityTax = is_object($entity) && isset($entity->taxonomy)
                        ? (string) $entity->taxonomy
                        : (string) $postType;

                    $matchesTax = false;
                    if ($value === 'all') {
                        $matchesTax = true;
                    } elseif ($value === 'category') {
                        $matchesTax = ($entityTax === 'category' || str_contains($entityTax, 'category'));
                    } elseif ($value === 'tag') {
                        $matchesTax = ($entityTax === 'tag' || str_contains($entityTax, 'tag'));
                    } else {
                        $matchesTax = ($entityTax === $value);
                    }

                    if ($operator === '==' && !$matchesTax) {
                        $groupMatches = false;
                        break;
                    } elseif ($operator === '!=' && $matchesTax) {
                        $groupMatches = false;
                        break;
                    }
                    continue;
                } elseif ($param === 'options_page') {
                    $knownOptionSlugs = AcfOptionsPage::pluck('slug')->all();
                    $isOptionEntity = ($entity === 'option' || $entity === 'options' || in_array($postType, array_merge(['options_page', 'options', 'global_options'], $knownOptionSlugs), true));

                    if (!$isOptionEntity) {
                        if ($operator === '==') {
                            $groupMatches = false;
                            break;
                        }
                        continue;
                    }

                    $matchesOption = ($value === $postType)
                        || ($postType === 'options_page' && $value === 'global_options')
                        || ($value === $entity);

                    if ($operator === '==' && !$matchesOption) {
                        $groupMatches = false;
                        break;
                    } elseif ($operator === '!=' && $matchesOption) {
                        $groupMatches = false;
                        break;
                    }
                    continue;
                }

                if ($param === 'page' && !is_numeric($value) && ($entity->original_slug ?? null) === $value) {
                    $actualValue = $value;
                }

                if ($operator === '==') {
                    if ($actualValue != $expectedValue) {
                        $groupMatches = false;
                        break;
                    }
                } elseif ($operator === '!=') {
                    if ($actualValue == $expectedValue) {
                        $groupMatches = false;
                        break;
                    }
                }
            }

            if ($groupMatches) {
                return true;
            }
        }

        return false;
    }
}
