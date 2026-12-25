<?php

/*
| Turkish validation messages for the rules this app uses;
| anything missing falls back to lang/en/validation.php.
*/

return [

    'after' => ':Attribute, :date tarihinden sonra olmalı.',
    'after_or_equal' => ':Attribute, :date ile aynı gün ya da daha sonra olmalı.',
    'array' => ':Attribute bir liste olmalı.',
    'confirmed' => ':Attribute doğrulaması eşleşmiyor.',
    'date_format' => ':Attribute geçerli bir tarih olmalı.',
    // The app only uses decimal:0,2 (prices in lira and kuruş).
    'decimal' => ':Attribute en fazla iki ondalık basamak içerebilir.',
    'email' => ':Attribute geçerli bir e-posta adresi olmalı.',
    'enum' => 'Seçilen :attribute geçersiz.',
    'exists' => 'Seçilen :attribute geçersiz.',
    'in' => 'Seçilen :attribute geçersiz.',
    'integer' => ':Attribute tam sayı olmalı.',
    'max' => [
        'array' => ':Attribute en fazla :max tane seçilebilir.',
        'numeric' => ':Attribute en fazla :max olabilir.',
        'string' => ':Attribute en fazla :max karakter olabilir.',
    ],
    'min' => [
        'array' => ':Attribute en az :min tane olmalı.',
        'numeric' => ':Attribute en az :min olmalı.',
        'string' => ':Attribute en az :min karakter olmalı.',
    ],
    'numeric' => ':Attribute bir sayı olmalı.',
    'current_password' => 'Şifre yanlış.',
    'password' => [
        'letters' => ':Attribute en az bir harf içermeli.',
        'numbers' => ':Attribute en az bir rakam içermeli.',
    ],
    'required' => ':Attribute alanı zorunludur.',
    'string' => ':Attribute metin olmalı.',
    'unique' => 'Bu :attribute zaten kullanılıyor.',

    // Field names as the forms label them. "name" is a person's name; a ticket type's name
    // is renamed in TicketTypeRequest::attributes().
    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'password' => 'şifre',
        'account_type' => 'hesap türü',
        'locale' => 'dil',
        'ticket_type_name' => 'bilet türü adı',
        'title' => 'etkinlik adı',
        'description' => 'açıklama',
        'venue_id' => 'mekan',
        'starts_at' => 'başlangıç',
        'ends_at' => 'bitiş',
        'categories' => 'kategoriler',
        'categories.*' => 'kategori',
        'price' => 'fiyat',
        'quantity' => 'adet',
        'quantities' => 'bilet adedi',
        'quantities.*' => 'bilet adedi',
        'q' => 'arama',
        'category' => 'kategori',
        'city' => 'şehir',
        'when' => 'tarih',
        'from' => 'başlangıç tarihi',
        'to' => 'bitiş tarihi',
        'role' => 'rol',
        'roles' => 'roller',
        'roles.*' => 'rol',
        'code' => 'bilet kodu',
        'device_name' => 'cihaz adı',
    ],

];
