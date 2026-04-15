<?php

$config = require_once('config.php');
echo json_encode([
    'resourcePath' => '/patient',
    'basePath' => $config['basePath'],
    'apis' => [

        [
            'path' => '/patient/sign-up',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name'=> 'clinic_id',
                            'paramType'=> 'form',
                            'description'=> 'Clinic ID',
                            'required'=> false,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number_iso',
                            'paramType' => 'form',
                            'description' => ' Phone Number - country iso2',
                            'required' => true,
                            'type' => 'srting',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alt_country_code',
                            'paramType' => 'form',
                            'description' => 'alternate country code',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number_iso',
                            'paramType' => 'form',
                            'description' => ' Alternate Number - country iso2',
                            'required' => false,
                            'type' => 'srting',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_country_code',
                            'paramType' => 'form',
                            'description' => 'fax country code',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number_iso',
                            'paramType' => 'form',
                            'description' => ' Fax Number - country iso2',
                            'required' => false,
                            'type' => 'srting',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-plessen',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-peak',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-telemed',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-texasvein',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-vetnow',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-careclick',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-medicus',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-ezaccess',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-rightway',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-oncallmed',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-medico',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/sign-up-ida',
            'description' => 'Create Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'username',
                            'paramType' => 'form',
                            'description' => 'Username',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'password',
                            'paramType' => 'form',
                            'description' => 'password',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_id',
                            'paramType' => 'form',
                            'description' => 'Device Id',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'device_type',
                            'paramType' => 'form',
                            'description' => 'Device Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'certification_type',
                            'paramType' => 'form',
                            'description' => 'Certification Type',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        
                    ],
                    'summary' => 'Save Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Save Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/update/{id}',
            'description' => 'Update Patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'first_name',
                            'paramType' => 'form',
                            'description' => 'First Name',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'last_name',
                            'paramType' => 'form',
                            'description' => 'Last Name',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'email',
                            'paramType' => 'form',
                            'description' => 'Email',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'date_of_birth',
                            'paramType' => 'form',
                            'description' => '2016-08-26',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'gender',
                            'paramType' => 'form',
                            'description' => 'M/F',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic_id',
                            'paramType' => 'form',
                            'description' => 'Clinic ID',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'profile_picture',
                            'paramType' => 'form',
                            'description' => "Image",
                            'required' => false,
                            'dataType' => 'file',
                            'paramType' => 'form'
                        ],
                        [
                            'name' => 'country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'phone_number',
                            'paramType' => 'form',
                            'description' => 'Phone Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alt_country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'alternate_number',
                            'paramType' => 'form',
                            'description' => 'Alternate Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_country_code',
                            'paramType' => 'form',
                            'description' => 'country code',
                            'required' => true,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'fax_number',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'language',
                            'paramType' => 'form',
                            'description' => 'Fax Number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'street',
                            'paramType' => 'form',
                            'description' => 'Street',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'country_id',
                            'paramType' => 'form',
                            'description' => 'Country ID',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'state_id',
                            'paramType' => 'form',
                            'description' => 'State ID',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'city',
                            'paramType' => 'form',
                            'description' => 'city',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'zipcode',
                            'paramType' => 'form',
                            'description' => 'Zipcode',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'is_insurence',
                            'paramType' => 'form',
                            'description' => 'is_insurence: yes/no',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'company_name',
                            'paramType' => 'form',
                            'description' => 'insurance company name',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_id',
                            'paramType' => 'form',
                            'description' => 'insurance subscriber id',
                            'required' => false,
                            'type' => 'integer',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'subscriber_relationship',
                            'paramType' => 'form',
                            'description' => 'subscriber relationship',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'social_security_number',
                            'paramType' => 'form',
                            'description' => 'social security number',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Update Patient',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Update Patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient',
            'description' => 'Patients list',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "user,address,clinic,insurance",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'user,address,clinic',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Patients list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/{id}',
            'description' => 'Delete patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Patients delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients list',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/{id}',
            'description' => 'View patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'clinic-key',
                            'paramType' => 'header',
                            'description' => 'Clinic Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "user,address,clinic,insurance",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'value' => 'user,address,clinic',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Patients view',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients view',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/upload-csv',
            'description' => 'upload-csv',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'csv_file',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                    ],
                    'summary' => 'upload patients via csv',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'upload patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/feedback',
            'description' => 'submit feedback',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'multiple array',
                            'required' => false,
                            'type' => 'submit_feedback',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Submit Feedback',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Submit Feedback',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ],
        [
            'path' => '/patient/add-file',
            'description' => 'Add patient profile',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                             [
                            'name' => 'filename',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        
                    ],
                    'summary' => 'Add Patient File',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'patient upload file',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/add-file-api',
            'description' => 'Upload patient profile files',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                             [
                            'name' => 'filename',
                            'paramType' => 'form',
                            'required' => false,
                            'type' => 'file',
                        ],
                        
                    ],
                    'summary' => 'Upload patient profile files',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'patient upload file',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
         [
            'path' => '/patient/delete-file/{id}',
            'description' => 'Delete file',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name'=> 'access-token',
                            'paramType'=> 'header',
                            'description'=> 'Authentication Token',
                            'required'=> true,
                            'type'=> 'string',
                            'format'=> 'int64'  
                        ],
                        [
                            'name' => 'id',
                            'description' => "File ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                   
                    ],
                    
                    'summary' => 'file delete',
                    'httpMethod' => 'DELETE',
                    'errorResponses' => [
                    ],
                    'nickname' => 'file delete',
                    "consumes"=> [
                                "application/json",
                                "application/xml"
                              ],
                ],
            ]
        ], 
        [
            'path' => '/patient/schedule-by-doctor',
            'description' => 'Doctor schedule',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "Doctor id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                         [
                            'name' => 'clinic_id',
                            'description' => "Clinic id",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'day',
                            'description' => "day",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                         
                    ],
                    'summary' => 'Doctor Schedule',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Doctor Schedule',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/questionnaire-answer/{doctor_id}',
            'description' => 'Doctor schedule',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "Doctor id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'path'
                        ]
                    ],
                    'summary' => 'Questionnaire Answers',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Questionnaire Answers',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/past-appointments',
            'description' => 'Past Appointments',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "doctor,speciality,clinic,doctorreviews",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'doctor,speciality,clinic,doctorreviews',
                            'defaultValue' => "doctor,speciality,clinic,doctorreviews",
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Past Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Past Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/past-appointments-api',
            'description' => 'Past Appointments api',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "doctor,speciality,clinic,doctorreviews",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'doctor,speciality,clinic,doctorreviews',
                            'defaultValue' => "doctor,speciality,clinic,doctorreviews",
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Past Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Past Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/upcoming-appointments',
            'description' => 'Past Appointments',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => '2016-08-22',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Past Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Past Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/review',
            'description' => 'Submit Patient Review',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'patient_review',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Submit Patient Review',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Submit Patient Review',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/csv',
            'description' => 'Submit Patient Csv',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'body',
                            'description' => 'add params',
                            'required' => true,
                            'type' => 'patient_csv',
                            'paramType' => 'body'
                        ],
                    ],
                    'summary' => 'Submit Patient Review',
                    'httpMethod' => 'POST',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Submit Patient Review',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/{id}/question-answers',
            'description' => 'Patient Question Answers',
            'operations' => [
                [
                    'parameters' => [
                         [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                         [

                            'name' => "expand",
                            'defaultValue' => "question_answer",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                    ],
                    'summary' => 'Patient Question Answers',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'reason',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/is-rating-review/{id}',
            'description' => 'View rating review given by patient',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Doctor ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'View rating review given by patient',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patients rating review',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/clnic-questionnair-status/{id}',
            'description' => 'get clinic questionnair status or reason of visit status',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "System Generated Clinic ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'get clinic questionnair status or reason of visit status',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'clinic questionner detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/{id}/uploaded-files',
            'description' => 'Patient Files',
            'operations' => [
                [
                    'parameters' => [
                         [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value'=>'id',
                            'paramType' => 'path'
                        ],
                         [

                            'name' => "page",
                            'defaultValue' => "1",
                            'paramType' => "query",
                            'description' => "",
                            'dataType' => "string",
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Patient Files',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'files',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/appointments',
            'description' => 'All Appointments',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'date',
                            'paramType' => 'query',
                            'description' => 'Format Y-m-d H:i:s',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'timezone',
                            'paramType' => 'query',
                            'description' => 'For example Asia/Calcutta',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'status',
                            'paramType' => 'query',
                            'description' => 'e.g. accept,pending',
                            'required' => false,
                            'type' => 'string',
                           'paramType' => 'query'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "doctor,speciality,doctorreviews,address,patient",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            //'value' => 'doctor,speciality,doctorreviews,address',
                            'defaultValue' => "doctor,speciality,doctorreviews,address,patient",
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'All Appointments',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'All Appointments',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/get-doctor-reason',
            'description' => 'Get doctor reason',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "system generated doctor_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'expand',
                            'description' => "reason",
                            'defaultValue' => "reason",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        
                    ],
                    'summary' => 'Get doctor reason',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get doctor reason',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/waiting-room-settings',
            'description' => 'Get waiting-room-settings list',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'doctor_id',
                            'description' => "system generated doctor_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'no_pagination',
                            'description' => "For no pagination (true)",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'waiting-room-settings list',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'waitingRoomSettingsList',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/questionnaire-ans-api',
            'description' => 'Get patient questionnaire answer',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'patient_id',
                            'description' => "system generated patient_id",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Get patient questionnaire answer',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get patient questionnaire answer',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/patient-insurance-api/{id}',
            'description' => 'Get patient insurance details',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => false,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'path'
                        ],
                    ],
                    'summary' => 'Get patient insurance details',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get patient insurance details',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/group/patient-group-detail',
            'description' => 'Get patient group details',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                        [
                            'name' => 'patient_id',
                            'description' => "Patient ID",
                            'required' => true,
                            'dataType' => 'integer',
                            'allowMultiple' => false,
                            'value' => 'id',
                            'paramType' => 'query'
                        ],
                    ],
                    'summary' => 'Get patient group details',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get patient group details',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/message-permission',
            'description' => 'Check messagging permission',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Check messagging permission',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Check messagging permission of patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/pending-appointments-count',
            'description' => 'Get Patient pending appointments count',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'timezone',
                            'description' => "timezone",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ],
                        [
                            'name' => 'date_time',
                            'description' => "date time should be (Y-m-d H:i:s)",
                            'required' => false,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'query'
                        ]
                    ],
                    'summary' => 'Get Patient pending appointments count',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get Patient pending appointments count',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/appointment-permission',
            'description' => 'Check appointment permission',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'appointment permission',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Check messagging permission of patient',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/patient/my-privileges',
            'description' => 'Get Patients privileges',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'paramType' => 'header',
                            'description' => 'Authentication Token',
                            'required' => true,
                            'type' => 'string',
                            'format' => 'int64'
                        ],
                    ],
                    'summary' => 'Get Patients privileges',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get Patients privileges',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        
        [
            'path' => '/prescription/get-patient-prescription',
            'description' => 'Patient prescription',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                         
                    ],
                    'summary' => 'Get patient prescription',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get patient prescription',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/get-patient-lab-test',
            'description' => 'Patient Lab Test',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                         
                    ],
                    'summary' => 'Get Patient Lab Test',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get Patient Lab Test',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/patient-radiologies',
            'description' => 'Patient Radiologies',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'page',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                        [
                            'name' => 'page_size',
                            'description' => "page",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                         
                    ],
                    'summary' => 'Get Patient Radiologiest',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Get Patient Radiologies',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/patient-prescription-detail',
            'description' => 'Patient prescription detail',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "id",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                                                
                         
                    ],
                    'summary' => 'Get Patient prescription detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patient prescription detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/patient-lab-test-detail',
            'description' => 'Patient Lab Test detail',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "id",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                                                
                         
                    ],
                    'summary' => 'Get Patient lab test detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patient lab test detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
        [
            'path' => '/prescription/patient-radiology-detail',
            'description' => 'Patient radiology detail',
            'operations' => [
                [
                    'parameters' => [
                        [
                            'name' => 'access-token',
                            'description' => "The user's access_token",
                            'required' => true,
                            'dataType' => 'string',
                            'allowMultiple' => false,
                            'paramType' => 'header'
                        ],
                        [
                            'name' => 'id',
                            'description' => "id",
                            'required' => true,
                            'dataType' => 'integer',                            
                            'paramType' => 'query'
                        ],                         
                                                
                         
                    ],
                    'summary' => 'Get Patient radiology detail',
                    'httpMethod' => 'GET',
                    'errorResponses' => [
                    ],
                    'nickname' => 'Patient radiology detail',
                    "consumes" => [
                        "application/json",
                        "application/xml"
                    ],
                ],
            ]
        ],
    ],
    'models' => [
         'login'=>[
            'id' => 'submit_feedback',
            'properties' => [
                              
            ]
        ],
        'patient_review' => [
            'id' => 'patient_review',
            'properties' => [
                'doctor_id' => [
                    'type' => 'integer'
                ],
                'review' => [
                    'type' => 'string'
                ],
                'rating' => [
                    'type' => 'string'
                ],
              ]
        ],        
        'patient_csv' => [
            'id' => 'patient_csv',
            'properties' => [
                'username' => [
                    'type' => 'string'
                ],
                'first_name' => [
                    'type' => 'string'
                ],
                'last_name' => [
                    'type' => 'string'
                ],
                'email' => [
                    'type' => 'string'
                ],
                'gender' => [
                    'type' => 'string'
                ],
                'country_code' => [
                    'type' => 'string'
                ],
                'phone_number' => [
                    'type' => 'string'
                ],
                'alt_country_code' => [
                    'type' => 'string'
                ],
                'alternate_number' => [
                    'type' => 'string'
                ],
                'date_of_birth' => [
                    'type' => 'string'
                ],
                'clinic' => [
                    'type' => 'string'
                ],
                'fax_country_code' => [
                    'type' => 'string'
                ],
                'fax_number' => [
                    'type' => 'string'
                ],
                'language' => [
                    'type' => 'string'
                ],
                'street' => [
                    'type' => 'string'
                ],
                'country' => [
                    'type' => 'string'
                ],
                'state' => [
                    'type' => 'string'
                ],
                'city' => [
                    'type' => 'string'
                ],
                'zipcode' => [
                    'type' => 'string'
                ],
              ]
        ],
    ],
    'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion'],
]);
