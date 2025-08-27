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

    'accepted' => 'The :attribute field must be accepted.',
    'accepted_if' => 'The :attribute field must be accepted when :other is :value.',
    'active_url' => 'The :attribute field must be a valid URL.',
    'after' => 'The :attribute field must be a date after :date.',
    'after_or_equal' => 'The :attribute field must be a date after or equal to :date.',
    'alpha' => 'The :attribute field must only contain letters.',
    'alpha_dash' => 'The :attribute field must only contain letters, numbers, dashes, and underscores.',
    'alpha_num' => 'The :attribute field must only contain letters and numbers.',
    'any_of' => 'The :attribute field is invalid.',
    'array' => 'The :attribute field must be an array.',
    'ascii' => 'The :attribute field must only contain single-byte alphanumeric characters and symbols.',
    'before' => 'The :attribute field must be a date before :date.',
    'before_or_equal' => 'The :attribute field must be a date before or equal to :date.',
    'between' => [
        'array' => 'The :attribute field must have between :min and :max items.',
        'file' => 'The :attribute field must be between :min and :max kilobytes.',
        'numeric' => 'The :attribute field must be between :min and :max.',
        'string' => 'The :attribute field must be between :min and :max characters.',
    ],
    'boolean' => 'The :attribute field must be true or false.',
    'can' => 'The :attribute field contains an unauthorized value.',
    'confirmed' => 'The :attribute field confirmation does not match.',
    'contains' => 'The :attribute field is missing a required value.',
    'current_password' => 'The password is incorrect.',
    'date' => 'The :attribute field must be a valid date.',
    'date_equals' => 'The :attribute field must be a date equal to :date.',
    'date_format' => 'The :attribute field must match the format :format.',
    'decimal' => 'The :attribute field must have :decimal decimal places.',
    'declined' => 'The :attribute field must be declined.',
    'declined_if' => 'The :attribute field must be declined when :other is :value.',
    'different' => 'The :attribute field and :other must be different.',
    'digits' => 'The :attribute field must be :digits digits.',
    'digits_between' => 'The :attribute field must be between :min and :max digits.',
    'dimensions' => 'The :attribute field has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'doesnt_end_with' => 'The :attribute field must not end with one of the following: :values.',
    'doesnt_start_with' => 'The :attribute field must not start with one of the following: :values.',
    'email' => 'The :attribute field must be a valid email address.',
    'ends_with' => 'The :attribute field must end with one of the following: :values.',
    'enum' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'extensions' => 'The :attribute field must have one of the following extensions: :values.',
    'file' => 'The :attribute field must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'array' => 'The :attribute field must have more than :value items.',
        'file' => 'The :attribute field must be greater than :value kilobytes.',
        'numeric' => 'The :attribute field must be greater than :value.',
        'string' => 'The :attribute field must be greater than :value characters.',
    ],
    'gte' => [
        'array' => 'The :attribute field must have :value items or more.',
        'file' => 'The :attribute field must be greater than or equal to :value kilobytes.',
        'numeric' => 'The :attribute field must be greater than or equal to :value.',
        'string' => 'The :attribute field must be greater than or equal to :value characters.',
    ],
    'hex_color' => 'The :attribute field must be a valid hexadecimal color.',
    'image' => 'The :attribute field must be an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field must exist in :other.',
    'integer' => 'The :attribute field must be an integer.',
    'ip' => 'The :attribute field must be a valid IP address.',
    'ipv4' => 'The :attribute field must be a valid IPv4 address.',
    'ipv6' => 'The :attribute field must be a valid IPv6 address.',
    'json' => 'The :attribute field must be a valid JSON string.',
    'list' => 'The :attribute field must be a list.',
    'lowercase' => 'The :attribute field must be lowercase.',
    'lt' => [
        'array' => 'The :attribute field must have less than :value items.',
        'file' => 'The :attribute field must be less than :value kilobytes.',
        'numeric' => 'The :attribute field must be less than :value.',
        'string' => 'The :attribute field must be less than :value characters.',
    ],
    'lte' => [
        'array' => 'The :attribute field must not have more than :value items.',
        'file' => 'The :attribute field must be less than or equal to :value kilobytes.',
        'numeric' => 'The :attribute field must be less than or equal to :value.',
        'string' => 'The :attribute field must be less than or equal to :value characters.',
    ],
    'mac_address' => 'The :attribute field must be a valid MAC address.',
    'max' => [
        'array' => 'The :attribute field must not have more than :max items.',
        'file' => 'The :attribute field must not be greater than :max kilobytes.',
        'numeric' => 'The :attribute field must not be greater than :max.',
        'string' => 'The :attribute field must not be greater than :max characters.',
    ],
    'max_digits' => 'The :attribute field must not have more than :max digits.',
    'mimes' => 'The :attribute field must be a file of type: :values.',
    'mimetypes' => 'The :attribute field must be a file of type: :values.',
    'min' => [
        'array' => 'The :attribute field must have at least :min items.',
        'file' => 'The :attribute field must be at least :min kilobytes.',
        'numeric' => 'The :attribute field must be at least :min.',
        'string' => 'The :attribute field must be at least :min characters.',
    ],
    'min_digits' => 'The :attribute field must have at least :min digits.',
    'missing' => 'The :attribute field must be missing.',
    'missing_if' => 'The :attribute field must be missing when :other is :value.',
    'missing_unless' => 'The :attribute field must be missing unless :other is :value.',
    'missing_with' => 'The :attribute field must be missing when :values is present.',
    'missing_with_all' => 'The :attribute field must be missing when :values are present.',
    'multiple_of' => 'The :attribute field must be a multiple of :value.',
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute field format is invalid.',
    'numeric' => 'The :attribute field must be a number.',
    'password' => [
        'letters' => 'The :attribute field must contain at least one letter.',
        'mixed' => 'The :attribute field must contain at least one uppercase and one lowercase letter.',
        'numbers' => 'The :attribute field must contain at least one number.',
        'symbols' => 'The :attribute field must contain at least one symbol.',
        'uncompromised' => 'The given :attribute has appeared in a data leak. Please choose a different :attribute.',
    ],
    'present' => 'The :attribute field must be present.',
    'present_if' => 'The :attribute field must be present when :other is :value.',
    'present_unless' => 'The :attribute field must be present unless :other is :value.',
    'present_with' => 'The :attribute field must be present when :values is present.',
    'present_with_all' => 'The :attribute field must be present when :values are present.',
    'prohibited' => 'The :attribute field is prohibited.',
    'prohibited_if' => 'The :attribute field is prohibited when :other is :value.',
    'prohibited_if_accepted' => 'The :attribute field is prohibited when :other is accepted.',
    'prohibited_if_declined' => 'The :attribute field is prohibited when :other is declined.',
    'prohibited_unless' => 'The :attribute field is prohibited unless :other is in :values.',
    'prohibits' => 'The :attribute field prohibits :other from being present.',
    'regex' => 'The :attribute field format is invalid.',
    'required' => 'The :attribute field is required.',
    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_if_accepted' => 'The :attribute field is required when :other is accepted.',
    'required_if_declined' => 'The :attribute field is required when :other is declined.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute field must match :other.',
    'size' => [
        'array' => 'The :attribute field must contain :size items.',
        'file' => 'The :attribute field must be :size kilobytes.',
        'numeric' => 'The :attribute field must be :size.',
        'string' => 'The :attribute field must be :size characters.',
    ],
    'starts_with' => 'The :attribute field must start with one of the following: :values.',
    'string' => 'The :attribute field must be a string.',
    'timezone' => 'The :attribute field must be a valid timezone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'uppercase' => 'The :attribute field must be uppercase.',
    'url' => 'The :attribute field must be a valid URL.',
    'ulid' => 'The :attribute field must be a valid ULID.',
    'uuid' => 'The :attribute field must be a valid UUID.',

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
        'study_program' => [
            'required' => 'Please select the program you want to apply for.',
            'string'   => 'The study program must be written in text.',
        ],
        'passport_photo' => [
            'required' => 'You must upload your passport photo.',
            'image'    => 'Your passport photo must be a valid image (jpg, png, etc).',
            'max'      => 'Your passport photo must not be larger than 2MB.',
        ],
        'surname' => [
            'required' => 'Please enter your surname.',
            'string'   => 'The surname must be valid text.',
        ],
        'given_name' => [
            'required' => 'Please enter your given name.',
            'string'   => 'The given name must be valid text.',
        ],
        'other_names' => [
            'string' => 'Other names must be valid text.',
        ],
        'gender' => [
            'required' => 'Please select your gender.',
            'in'       => 'Gender must be either Male or Female.',
        ],
        'date_of_birth' => [
            'required' => 'Please enter your date of birth.',
            'date'     => 'The date of birth must be a valid date.',
        ],
        'id_proof' => [
            'required' => 'Please upload your identification document.',
            'max'      => 'The identification document must not be larger than 5MB.',
        ],
        'residence' => [
            'required' => 'Please provide your place of residence.',
            'string'   => 'Residence must be written in text.',
        ],
        'district' => [
            'required' => 'Please provide your district.',
            'string'   => 'District must be written in text.',
        ],
        'nationality' => [
            'required' => 'Please enter your nationality.',
            'string'   => 'Nationality must be written in text.',
        ],
        'email' => [
            'email' => 'Please enter a valid email address.',
        ],
        'phone' => [
            'required' => 'Please provide your phone number.',
            'string'   => 'Phone number must be written in text.',
        ],
        'first_choice' => [
            'string' => 'First choice must be written in text.',
        ],
        'second_choice' => [
            'string' => 'Second choice must be written in text.',
        ],
        'session_of_study' => [
            'string' => 'Session of study must be written in text.',
        ],
        'uce' => [
            'required' => 'Please upload your UCE certificate.',
            'file'     => 'The UCE certificate must be a valid file.',
            'max'      => 'The UCE certificate file must not be larger than 5MB.',
        ],
        'uace' => [
            'file' => 'The UACE certificate must be a valid file.',
            'max'  => 'The UACE certificate file must not be larger than 5MB.',
        ],
        'former_school' => [
            'string' => 'Former school must be written in text.',
        ],
        'transcript' => [
            'required' => 'Please upload your academic transcript.',
            'file'     => 'The transcript must be a valid file.',
            'max'      => 'The transcript file must not be larger than 5MB.',
        ],
        'guardians' => [
            'required' => 'Please provide the name of your guardian.',
            'string'   => 'Guardian’s name must be valid text.',
        ],
        'guardian_residence' => [
            'required' => 'Please provide your guardian’s residence.',
            'string'   => 'Guardian’s residence must be valid text.',
        ],
        'guardian_occupation' => [
            'required' => 'Please provide your guardian’s occupation.',
            'string'   => 'Guardian’s occupation must be valid text.',
        ],
        'guardian_contact' => [
            'required' => 'Please provide your guardian’s contact.',
            'string'   => 'Guardian’s contact must be valid text.',
        ],
        'hostel' => [
            'string' => 'Hostel must be written in text.',
        ],
        'how_did_you_hear' => [
            'string' => 'This field must be written in text.',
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

    'attributes' => [
        'study_program'       => 'study program',
        'passport_photo'      => 'passport photo',
        'surname'             => 'surname',
        'given_name'          => 'given name',
        'other_names'         => 'other names',
        'gender'              => 'gender',
        'date_of_birth'       => 'date of birth',
        'id_proof'            => 'identification document',
        'residence'           => 'residence',
        'district'            => 'district',
        'nationality'         => 'nationality',
        'email'               => 'email address',
        'phone'               => 'phone number',
        'first_choice'        => 'first choice',
        'second_choice'       => 'second choice',
        'session_of_study'    => 'session of study',
        'uce'                 => 'UCE certificate',
        'uace'                => 'UACE certificate',
        'former_school'       => 'former school',
        'transcript'          => 'transcript',
        'guardians'           => 'guardian’s name',
        'guardian_residence'  => 'guardian’s residence',
        'guardian_occupation' => 'guardian’s occupation',
        'guardian_contact'    => 'guardian’s contact',
        'hostel'              => 'hostel',
        'how_did_you_hear'    => 'referral source',
    ]

];
