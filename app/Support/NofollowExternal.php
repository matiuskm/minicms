<?php

namespace App\Support;

/** nofollow only external links; own domains (this site, zarvenio.id) keep passing authority. */
class NofollowExternal extends \HTMLPurifier_AttrTransform
{
    public function transform($attr, $config, $context)
    {
        $host = strtolower((string) parse_url($attr['href'] ?? '', PHP_URL_HOST));
        $own = [parse_url((string) config('app.url'), PHP_URL_HOST), 'zarvenio.id'];
        $isOwn = $host === '' || array_filter($own, fn ($o) => $o && ($host === $o || str_ends_with($host, ".{$o}")));
        if (! $isOwn) {
            $attr['rel'] = trim(($attr['rel'] ?? '').' nofollow');
        }

        return $attr;
    }
}
