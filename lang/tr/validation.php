<?php

/*
| Turkish validation messages. Only the rules this app uses so far;
| anything missing falls back to lang/en/validation.php.
*/

return [

    'confirmed' => ':Attribute doğrulaması eşleşmiyor.',
    'email' => ':Attribute geçerli bir e-posta adresi olmalı.',
    'in' => 'Seçilen :attribute geçersiz.',
    'max' => [
        'string' => ':Attribute en fazla :max karakter olabilir.',
    ],
    'min' => [
        'string' => ':Attribute en az :min karakter olmalı.',
    ],
    'required' => ':Attribute alanı zorunludur.',
    'string' => ':Attribute metin olmalı.',
    'unique' => 'Bu :attribute zaten kullanılıyor.',

    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'password' => 'şifre',
        'account_type' => 'hesap türü',
        'locale' => 'dil',
    ],

];
