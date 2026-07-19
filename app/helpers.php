<?php

if (! function_exists('lang')) {
    function lang(string $key, array $replace = [], ?string $locale = null): string
    {
        return __($key, $replace, $locale);
    }
}

if (! function_exists('locale_dir')) {
    function locale_dir(): string
    {
        return app()->getLocale() === 'ar' ? 'rtl' : 'ltr';
    }
}

if (! function_exists('locale_class')) {
    function locale_class(string $rtlClass, string $ltrClass): string
    {
        return app()->getLocale() === 'ar' ? $rtlClass : $ltrClass;
    }
}
