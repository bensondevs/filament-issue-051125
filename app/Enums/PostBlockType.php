<?php

namespace App\Enums;

use App\Enums\Concerns\EnumExtensions;
use Filament\Support\Contracts\HasLabel;

enum PostBlockType: string implements HasLabel
{
    use EnumExtensions;

    case H2 = 'h2';

    case H3 = 'h3';

    case Paragraph = 'paragraph';

    case Image = 'image';

    case UploadedImage = 'uploaded_image';

    public static function insideTableOfContents(): array
    {
        return [self::H2, self::H3];
    }

    public function shouldUseTextInput(): bool
    {
        return $this->isIn([self::H2, self::H3, self::Image]);
    }

    public function shouldUseRichEditor(): bool
    {
        return $this->is(self::Paragraph);
    }

    public function shouldHaveImageSizeSettings(): bool
    {
        return $this->isIn([self::Image, self::UploadedImage]);
    }

    public function shouldHaveImageUpload(): bool
    {
        return $this->is(self::UploadedImage);
    }

    public function shouldStripTags(): bool
    {
        return $this->isNot(self::Paragraph);
    }
}
