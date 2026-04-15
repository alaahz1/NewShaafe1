<?php
$config = require_once('config.php');
echo json_encode([
    'apis' => [
        [
            'path' => '/account.php',
            'description' => 'Account APIs',
        ],
        [
            'path' => '/listing.php',
            'description' => 'Listing APIs',
        ],
        [
            'path' => '/clinic.php',
            'description' => 'Clinic APIs',
        ],
        [
            'path' => '/doctor.php',
            'description' => 'Doctor APIs',
        ],
        [
            'path' => '/patient.php',
            'description' => 'Patient APIs',
        ],

        [
            'path' => '/dischargesummary.php',
            'description' => 'Discharge Summary APIs',
        ],
        [
            'path' => '/doctor-schedule.php',
            'description' => 'Doctor schedule APIs',
        ],
        [
            'path' => '/question.php',
            'description' => 'Question APIs',

        ],
        [
            'path' => '/reason-to-visit.php',
            'description' => 'Reason to visit APIs',

        ],
        [
            'path' => '/doctor-visit-reason.php',
            'description' => 'Doctor visit reason APIs',

        ],
        [
            'path' => '/notification.php',
            'description' => 'Notification APIs',

        ],
        [
            'path' => '/doctor-invite-email.php',
            'description' => 'Docotor Invitation Email APIs',

        ],

        [
            'path' => '/appointment.php',
            'description' => 'Patient Appointment APIs',
        ],
        [
            'path' => '/doctor-questionnaire.php',
            'description' => 'Docotor Questinnaire APIs',

        ],
        [
            'path' => '/message.php',
            'description' => 'Message APIs',

        ],
        [
            'path' => '/daily-appointments.php',
            'description' => 'One day appointment APIs',

        ],
        [
            'path' => '/chat.php',
            'description' => 'Chat module APIs',

        ],
        [
            'path' => '/cart.php',
            'description' => 'Cart module APIs',

        ],
        [
            'path' => '/eprescribe.php',
            'description' => 'Preffered Pharmacy APIs',

        ],
        ],
    'basePath' =>  $config['basePathSwagger'],
    'apiUrl' => $config['apiUrl'],
     'apiVersion' => $config['apiVersion'],
    'swaggerVersion' => $config['swaggerVersion']
]);
