(function() {
    'use strict';

    function AdminService() {
        /*
         * Clinic fields
         */
        this.clinicForm = {
            'username': '',
            'email': '',
            //'password': '',
            //'confirm_password': '',
            'clinic_name': '',
            'contact_name': '',
            'phone_number': '',
            'street': '',
            'booking_type': 'normal',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'number_of_doctors': '',
            'clinic_logo': '',
            'add_cart':0,
            'number_of_cart':'',
            'user_pic': '',
            'signature_pic': '',
            'emr_link':'',
            'e_prescribe':'',
            'stripe_private_key':'',
            'stripe_public_key':'',
            'authorize_private_key':'',
            'authorize_public_key':'',
            'goldenpay_merchant_name':'',
            'goldenpay_authkey':'',
            'doctor_privileges': {},
            'patient_privileges': {},
            'clinic_id':[],
            'emr_list_id':'',
            'allow_messaging':1,
            'eazyscripts':0,
            'email_sent_from':''
            
        };
        /*
         * Doctor fields
         */
        this.doctorForm = {
            'username': '',
            'email': '',
            'first_name': '',
            'last_name': '',
            //'password': '',
            //'confirm_password': '',
            'date_of_birth': '',
            'gender': '',
            'clinic_id': '',
            'clinicIds': '',
            'profile_picture': '',
            'phone_number': '',
            'alternate_number': '',
            'street': '',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'title': '',
            'medical_school': '',
            'website': '',
            'residency': '',
            'fellowship': '',
            'speciality_id': '',
            'degree': '',
            'npi_number': '',
             specialityIds: [],
            'resource_id':'',
            'languageIds':[],
            'language_id':'',
        };

        this.licenseFields = [{
                'license_state_id': '',
                'expiration_date': ''
            }];
        /*
         * Patient fields
         */
        this.patientForm = {
            'username': '',
            'email': '',
            'first_name': '',
            'last_name': '',
            'date_of_birth': '',
            'user_dob': '',
            'gender': '',
            'clinic_id': '',
            'profile_picture': '',
            'phone_number': '',
            'alternate_number': '',
            'fax_number': '',
            'language': '',
            'street': '',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'company_name': '',
            'subscriber_id': '',
            'subscriber_relationship': '',
            'social_security_number': '',
            'other':'',
            'group_name':'',
            'recieve_alert[email]': false,  
            'recieve_alert[sms]': false  
        };
        /*
         * Question Fields
         */
         this.questionForm = { 
        'name':'', 
        'options':{}
        };
       /*
        * Email Invite
        */
        this.emailInviteForm = { 
        'username':'', 
        'email':''
        };
        /*
         * Clinic admin form fields
         */
        this.clinicAdminForm = {
            'username': '',
            'first_name': '',
            'last_name': '',
            'clinic_role': '',
            'email': '',
            //'password': '',
            //'confirm_password': '',
            'phone_number': '',
            'street': '',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'clinic_id':''
        };

        /*
         * Patient Dependent
         */
        this.patientDependentForm = {
            'dependent_name': '', 
            'dob': '',
            'relation': '',
            'gender': '',
            'other':'',
        };

         /*
         * Clinic Tools
         */
        this.clinicToolForm = {
            'clinic_id': '', 
            'name': '',
            'link': '',
        };

        /*
         * Doctor Tools
         */
        this.doctorToolForm = {
            'clinic_id': '', 
            'name': '',
            'link': '',
        };

        /*
         * Version Setting
         */
        this.versionSettingForm = {
            'version_type': '', 
            'version_name': '',
            'version_code': '',
        };
        
        
        /*
         * Admin setting fields
         */
        this.adminSettingForm = {
            'name': '',            
            'clinic_logo': '',            
            'clinic_image': '',            
        };
        
        
        /*
         * CSV Dependent
         */
        this.csvForm = {
            'user_type': 'patient', 
            'csv_file': '',
        };
        
        this.csvPatientHeaderForm = {
            'username': '',
            'first_name': '',
            'last_name': '',
            'email': '',
            'gender': '',
            'country_code': '',
            'phone_number': '',
            'alt_country_code': '',
            'alternate_number': '',
            'date_of_birth': '',
            'clinic': '',
            'fax_country_code': '',
            'fax_number': '',
            'language': '',
            'street': '',
            'country': '',
            'state': '',
            'city': '',
            'zipcode': '',
            'subscriber_id': '',
            'company_name':'',
            'subscriber_relationship':'',
            'group_name': '',
            'sponsor': '',
            'activation_date':'',
            'termination_date':'',
        };
        this.csvDoctorHeaderForm = {
            'username': '',
            'first_name': '',
            'last_name': '',
            'email': '',
            'date_of_birth': '',
            'gender': '',
            'country_code': '',
            'phone_number': '',
            'alt_country_code': '',
            'alternate_number': '',
            'title': '',
            'clinic': '',
            'medical_school': '',
            'website': '',
            'residency': '',
            'fellowship': '',
            'speciality': '',
            'degree': '',
            'npi_number': '',
            'street': '',
            'country': '',
            'state': '',
            'city': '',
            'zipcode': '',
            'mode_of_appointment': '',
            'payment_mode': '',
            'update_questionnaire': '',
            'reason_for_visit': '',
            'medical_license_country': '',
            'medical_license_state': '',
            'expiration_date': '',
        };
        
        /*
         * Clinic admin form fields
         */
        this.nurseForm = {
            'username': '',
            'first_name': '',
            'last_name': '',            
            'email': '',
            'phone_number': '',
            'street': '',
            'country_id': '',
            'state_id': '',
            'city': '',
            'zipcode': '',
            'clinic_id':''
        };
      

    }

    angular.module('careclixApp.Admin').service('AdminService', [AdminService]);
})();

