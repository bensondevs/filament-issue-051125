<?php

namespace App\Data\Blog;

class MetaTag
{
    public function __construct(
        public string $type,
        public string $key,
        public string $value,
        public string $content,
    ) {}

    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'key' => $this->key,
            'value' => $this->value,
            'content' => $this->content,
        ];
    }

    public function asHtmlTag(): string
    {
        return match ($this->type) {
            'meta' => sprintf(
                '<meta %s="%s" content="%s">',
                e($this->key),
                e($this->value),
                e($this->content)
            ),
            'link' => sprintf(
                '<link %s="%s" href="%s">',
                e($this->key),
                e($this->value),
                e($this->content)
            ),
            'title' => sprintf(
                '<title>%s</title>',
                e($this->content)
            ),
            'script' => sprintf(
                '<script type="%s">%s</script>',
                e($this->value ?? 'application/ld+json'),
                $this->content,
            ),
            default => '',
        };
    }
}
