<?php

return [
    'locales' => [
        'en',
        'th',
    ],
    'locale_separator' => '-',
    'locale' => null,
    'use_default_fallback' => false,
    'use_fallback' => false,
    'fallback_locale' => 'en',
    'translation_model_namespace' => 'App\Models',
    'translation_suffix' => 'Translation',
    'locale_key' => 'locale',
    'to_array_always_loads_translations' => false,
    'rule_factory' => [
        'format' => \Astrotomic\Translatable\Validation\RuleFactory::FORMAT_ARRAY,
        'prefix' => '%',
        'suffix' => '%',
    ],
];
