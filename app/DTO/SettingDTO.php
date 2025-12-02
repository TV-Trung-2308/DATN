<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class SettingDTO extends Data
{
    public function __construct(
        public string $logo,
        public ?string $payment_image,
        public ?string $description,
        public ?array $header_links,
        public ?array $social_networks,
        public ?array $services,
        public ?array $comments,
        public ?array $first_footer_links,
        public ?array $second_footer_links,
        public ?array $contact_links,
        public ?array $payment_detail,
        public ?array $footer_payment_services,
        public ?array $footer_links,
        public ?string $first_footer_label,
        public int $freeship_price,
        public int $cod,
        public ?int $default_payment_type,
        public ?string $second_footer_label,
        public ?string $contact_label,
        public ?string $footer_copyright,
    ) {
        $this->logo = asset('storage/'.$this->logo);
        $this->payment_image = isset($this->payment_image) ? asset('storage/'.$this->payment_image) : null;

    }
}
