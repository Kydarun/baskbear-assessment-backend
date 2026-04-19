<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute จะต้องได้รับการยอมรับ',
    'accepted_if' => ':attribute จะต้องได้รับการยอมรับเมื่อ :other คือ :value',
    'active_url' => ':attribute ไม่ใช่ URL ที่ถูกต้อง',
    'after' => ':attribute จะต้องเป็นวันที่หลังจาก :date',
    'after_or_equal' => ':attribute จะต้องเป็นวันที่หลังจากหรือตรงกับ :date',
    'alpha' => ':attribute จะต้องประกอบด้วยตัวอักษรเท่านั้น',
    'alpha_dash' => ':attribute จะต้องประกอบด้วยตัวอักษร ตัวเลข ขีดกลาง และขีดล่างเท่านั้น',
    'alpha_num' => ':attribute จะต้องประกอบด้วยตัวอักษรและตัวเลขเท่านั้น',
    'array' => ':attribute จะต้องเป็นอาร์เรย์',
    'ascii' => ':attribute จะต้องประกอบด้วยตัวอักษรและสัญลักษณ์แบบ single-byte เท่านั้น',
    'before' => ':attribute จะต้องเป็นวันที่ก่อน :date',
    'before_or_equal' => ':attribute จะต้องเป็นวันที่ก่อนหรือตรงกับ :date',
    'between' => [
        'array' => ':attribute จะต้องมีรายการระหว่าง :min และ :max รายการ',
        'file' => ':attribute จะต้องมีขนาดระหว่าง :min และ :max กิโลไบต์',
        'numeric' => ':attribute จะต้องอยู่ระหว่าง :min และ :max',
        'string' => ':attribute จะต้องมีความยาวระหว่าง :min และ :max ตัวอักษร',
    ],
    'boolean' => ':attribute จะต้องเป็นค่าจริงหรือเท็จ',
    'can' => ':attribute มีค่าที่ไม่ได้รับอนุญาต',
    'confirmed' => 'การยืนยัน :attribute ไม่ตรงกัน',
    'contains' => ':attribute ขาดค่าที่จำเป็น',
    'current_password' => 'รหัสผ่านไม่ถูกต้อง',
    'date' => ':attribute ไม่ใช่วันที่ที่ถูกต้อง',
    'date_equals' => ':attribute จะต้องเป็นวันที่ที่ตรงกับ :date',
    'date_format' => ':attribute ไม่ตรงตามรูปแบบ :format',
    'decimal' => ':attribute จะต้องมีทศนิยม :decimal ตำแหน่ง',
    'declined' => ':attribute จะต้องถูกปฏิเสธ',
    'declined_if' => ':attribute จะต้องถูกปฏิเสธเมื่อ :other คือ :value',
    'different' => ':attribute และ :other จะต้องแตกต่างกัน',
    'digits' => ':attribute จะต้องเป็นตัวเลข :digits หลัก',
    'digits_between' => ':attribute จะต้องมีตัวเลขระหว่าง :min และ :max หลัก',
    'dimensions' => ':attribute มีขนาดรูปภาพที่ไม่ถูกต้อง',
    'distinct' => ':attribute มีค่าที่ซ้ำกัน',
    'doesnt_contain' => ':attribute ต้องไม่มีค่าดังต่อไปนี้: :values',
    'doesnt_end_with' => ':attribute ต้องไม่ลงท้ายด้วยค่าดังต่อไปนี้: :values',
    'doesnt_start_with' => ':attribute ต้องไม่เริ่มต้นด้วยค่าดังต่อไปนี้: :values',
    'email' => ':attribute จะต้องเป็นที่อยู่อีเมลที่ถูกต้อง',
    'encoding' => ':attribute จะต้องมีการเข้ารหัสในรูปแบบ :encoding',
    'ends_with' => ':attribute จะต้องลงท้ายด้วยหนึ่งในค่าดังต่อไปนี้: :values',
    'enum' => ':attribute ที่เลือกไม่ถูกต้อง',
    'exists' => ':attribute ที่เลือกไม่ถูกต้อง',
    'extensions' => ':attribute จะต้องมีนามสกุลไฟล์ดังต่อไปนี้: :values',
    'file' => ':attribute จะต้องเป็นไฟล์',
    'filled' => ':attribute จะต้องมีค่า',
    'gt' => [
        'array' => ':attribute จะต้องมีรายการมากกว่า :value รายการ',
        'file' => ':attribute จะต้องมีขนาดใหญ่กว่า :value กิโลไบต์',
        'numeric' => ':attribute จะต้องมากกว่า :value',
        'string' => ':attribute จะต้องมีความยาวมากกว่า :value ตัวอักษร',
    ],
    'gte' => [
        'array' => ':attribute จะต้องมีรายการตั้งแต่ :value รายการขึ้นไป',
        'file' => ':attribute จะต้องมีขนาดใหญ่กว่าหรือเท่ากับ :value กิโลไบต์',
        'numeric' => ':attribute จะต้องมากกว่าหรือเท่ากับ :value',
        'string' => ':attribute จะต้องมีความยาวมากกว่าหรือเท่ากับ :value ตัวอักษร',
    ],
    'hex_color' => ':attribute จะต้องเป็นรหัสสีฐานสิบหกที่ถูกต้อง',
    'image' => ':attribute จะต้องเป็นรูปภาพ',
    'in' => ':attribute ที่เลือกไม่ถูกต้อง',
    'in_array' => ':attribute จะต้องมีอยู่ใน :other',
    'in_array_keys' => ':attribute จะต้องประกอบด้วยคีย์ใดคีย์หนึ่งดังต่อไปนี้: :values',
    'integer' => ':attribute จะต้องเป็นจำนวนเต็ม',
    'ip' => ':attribute จะต้องเป็นที่อยู่ IP ที่ถูกต้อง',
    'ipv4' => ':attribute จะต้องเป็นที่อยู่ IPv4 ที่ถูกต้อง',
    'ipv6' => ':attribute จะต้องเป็นที่อยู่ IPv6 ที่ถูกต้อง',
    'json' => ':attribute จะต้องเป็นข้อความ JSON ที่ถูกต้อง',
    'list' => ':attribute จะต้องเป็นรายการ',
    'lowercase' => ':attribute จะต้องเป็นตัวพิมพ์เล็ก',
    'lt' => [
        'array' => ':attribute จะต้องมีรายการน้อยกว่า :value รายการ',
        'file' => ':attribute จะต้องมีขนาดเล็กกว่า :value กิโลไบต์',
        'numeric' => ':attribute จะต้องน้อยกว่า :value',
        'string' => ':attribute จะต้องมีความยาวน้อยกว่า :value ตัวอักษร',
    ],
    'lte' => [
        'array' => ':attribute จะต้องมีรายการไม่เกิน :value รายการ',
        'file' => ':attribute จะต้องมีขนาดเล็กกว่าหรือเท่ากับ :value กิโลไบต์',
        'numeric' => ':attribute จะต้องน้อยกว่าหรือเท่ากับ :value',
        'string' => ':attribute จะต้องมีความยาวน้อยกว่าหรือเท่ากับ :value ตัวอักษร',
    ],
    'mac_address' => ':attribute จะต้องเป็นที่อยู่ MAC ที่ถูกต้อง',
    'max' => [
        'array' => ':attribute จะต้องมีรายการไม่เกิน :max รายการ',
        'file' => ':attribute จะต้องมีขนาดไม่เกิน :max กิโลไบต์',
        'numeric' => ':attribute จะต้องไม่มากกว่า :max',
        'string' => ':attribute จะต้องมีความยาวไม่เกิน :max ตัวอักษร',
    ],
    'max_digits' => ':attribute จะต้องมีตัวเลขไม่เกิน :max หลัก',
    'mimes' => ':attribute จะต้องเป็นไฟล์ประเภท: :values',
    'mimetypes' => ':attribute จะต้องเป็นไฟล์ประเภท: :values',
    'min' => [
        'array' => ':attribute จะต้องมีรายการอย่างน้อย :min รายการ',
        'file' => ':attribute จะต้องมีขนาดอย่างน้อย :min กิโลไบต์',
        'numeric' => ':attribute จะต้องอย่างน้อย :min',
        'string' => ':attribute จะต้องมีความยาวอย่างน้อย :min ตัวอักษร',
    ],
    'min_digits' => ':attribute จะต้องมีตัวเลขอย่างน้อย :min หลัก',
    'missing' => ':attribute จะต้องไม่มีอยู่',
    'missing_if' => ':attribute จะต้องไม่มีอยู่เมื่อ :other คือ :value',
    'missing_unless' => ':attribute จะต้องไม่มีอยู่เว้นแต่ :other คือ :value',
    'missing_with' => ':attribute จะต้องไม่มีอยู่เมื่อมี :values',
    'missing_with_all' => ':attribute จะต้องไม่มีอยู่เมื่อมี :values ครบทั้งหมด',
    'multiple_of' => ':attribute จะต้องเป็นพหุคูณของ :value',
    'not_in' => ':attribute ที่เลือกไม่ถูกต้อง',
    'not_regex' => 'รูปแบบของ :attribute ไม่ถูกต้อง',
    'numeric' => ':attribute จะต้องเป็นตัวเลข',
    'password' => [
        'letters' => ':attribute จะต้องประกอบด้วยตัวอักษรอย่างน้อยหนึ่งตัว',
        'mixed' => ':attribute จะต้องประกอบด้วยตัวพิมพ์ใหญ่และตัวพิมพ์เล็กอย่างน้อยหนึ่งตัว',
        'numbers' => ':attribute จะต้องประกอบด้วยตัวเลขอย่างน้อยหนึ่งตัว',
        'symbols' => ':attribute จะต้องประกอบด้วยเครื่องหมายหรือสัญลักษณ์อย่างน้อยหนึ่งตัว',
        'uncompromised' => ':attribute ที่ระบุปรากฏอยู่ในข้อมูลที่รั่วไหล โปรดเลือก :attribute ใหม่',
    ],
    'present' => ':attribute จะต้องมีอยู่',
    'present_if' => ':attribute จะต้องมีอยู่เมื่อ :other คือ :value',
    'present_unless' => ':attribute จะต้องมีอยู่เว้นแต่ :other คือ :value',
    'present_with' => ':attribute จะต้องมีอยู่เมื่อมี :values',
    'present_with_all' => ':attribute จะต้องมีอยู่เมื่อมี :values ครบทั้งหมด',
    'prohibited' => ':attribute ถูกห้ามระบุ',
    'prohibited_if' => ':attribute ถูกห้ามระบุเมื่อ :other คือ :value',
    'prohibited_if_accepted' => ':attribute ถูกห้ามระบุเมื่อ :other ได้รับการยอมรับ',
    'prohibited_if_declined' => ':attribute ถูกห้ามระบุเมื่อ :other ถูกปฏิเสธ',
    'prohibited_unless' => ':attribute ถูกห้ามระบุเว้นแต่ :other จะเป็นหนึ่งในค่า :values',
    'prohibits' => ':attribute ห้ามไม่ให้มี :other',
    'regex' => 'รูปแบบของ :attribute ไม่ถูกต้อง',
    'required' => 'โปรดระบุ :attribute',
    'required_array_keys' => ':attribute จะต้องประกอบด้วยข้อมูลของ: :values',
    'required_if' => 'โปรดระบุ :attribute เมื่อ :other คือ :value',
    'required_if_accepted' => 'โปรดระบุ :attribute เมื่อ :other ได้รับการยอมรับ',
    'required_if_declined' => 'โปรดระบุ :attribute เมื่อ :other ถูกปฏิเสธ',
    'required_unless' => 'โปรดระบุ :attribute เว้นแต่ :other จะเป็นหนึ่งในค่า :values',
    'required_with' => 'โปรดระบุ :attribute เมื่อมีการระบุ :values',
    'required_with_all' => 'โปรดระบุ :attribute เมื่อมีการระบุ :values ครบทั้งหมด',
    'required_without' => 'โปรดระบุ :attribute เมื่อไม่มีการระบุ :values',
    'required_without_all' => 'โปรดระบุ :attribute เมื่อไม่มีการระบุ :values ใดๆ เลย',
    'same' => ':attribute และ :other จะต้องตรงกัน',
    'size' => [
        'array' => ':attribute จะต้องประกอบด้วยรายการจำนวน :size รายการ',
        'file' => ':attribute จะต้องมีขนาด :size กิโลไบต์',
        'numeric' => ':attribute จะต้องมีค่าเท่ากับ :size',
        'string' => ':attribute จะต้องมีความยาว :size ตัวอักษร',
    ],
    'starts_with' => ':attribute จะต้องเริ่มต้นด้วยหนึ่งในค่าดังต่อไปนี้: :values',
    'string' => ':attribute จะต้องเป็นข้อความ',
    'timezone' => ':attribute จะต้องเป็นเขตเวลาที่ถูกต้อง',
    'unique' => ':attribute นี้ถูกใช้ไปแล้ว',
    'uploaded' => 'การอัปโหลด :attribute ล้มเหลว',
    'uppercase' => ':attribute จะต้องเป็นตัวพิมพ์ใหญ่',
    'url' => ':attribute จะต้องเป็น URL ที่ถูกต้อง',
    'ulid' => ':attribute จะต้องเป็น ULID ที่ถูกต้อง',
    'uuid' => ':attribute จะต้องเป็น UUID ที่ถูกต้อง',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'ข้อความที่ปรับแต่งเอง',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
