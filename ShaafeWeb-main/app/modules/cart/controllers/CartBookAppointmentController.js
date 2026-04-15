!(function () {
    'use strict';

    function CartBookAppointmentController($scope, $rootScope, $state, $stateParams, $timeout, $filter, $window, CartService, Service, UtilityService, UtilityFactory, $translatePartialLoader) {
        /**
         * @cart bookoing step form
         */
        $translatePartialLoader.addPart('patient');
        $scope.userDetail = $rootScope.user;
        $scope.cartStepOne = true;
        $scope.cartStepTwo = false;
        $scope.cartStepThree = false;
        $scope.cartStepFour = false;
        $scope.cartInfo = [];
        $scope.insurenceDetail = {};
        $scope.appointment_id = '';
        $scope.appointment_code = '';
        $scope.clinicInfo = [];
        $scope.groupInfo = [];
        $scope.opend = [];
        if ($rootScope.userRole === 'nurse') {
            $scope.patientId = $stateParams.patient;
        } else {
            $scope.patientId = $scope.userDetail.patients[0]['id'];
        }

        $scope.appointmentFormObj = angular.copy({
            'appointment': {
                note: '',
                patient_id: $scope.patientId,
                timezone: UtilityService.currentTimezone(),
                date: UtilityService.currentDate(),
                date_time: UtilityService.currentDateTime(),
            },
            'reason': '',
            'questionnaire': '',
            'payment': {
                token: $scope.client_key,
                amount: $scope.amount,
                card: ''
            },
            'is_insurance': false,
            cart_id: $stateParams.id
        });

        $scope.cardObj = angular.copy({
            card_number: '',
            month: '',
            year: '',
            card_name: '',
            cvv_number: ''
        });

        $scope.questionnaireDateOptions = {
            // dateDisabled: disabled,
            //            formatYear: 'yy',
            maxDate: new Date(),
            minDate: new Date(1950, 1, 1),
            showWeeks: false,
        };

        $scope.localeList = angular.copy(UtilityFactory.goldenPayLocale()); //-- 26122017
        $scope.cardTypelist = angular.copy(UtilityFactory.goldenPayCardType()); //-- 26122017
        $scope.goldenpayObj = angular.copy({
            locale: 'en',
            cardType: 'v'
        });

        $scope.appointmentForm = $scope.appointmentFormObj;
        $scope.cardYears = UtilityFactory.cardYears();
        $scope.cardForm = angular.copy($scope.cardObj);
        $scope.goldenPayStatus = false;
        $scope.insurenceVerifyStatus = false;
        $scope.term = { accept_terms_condition: false };
        $scope.currentPaymentTab = 'card';

        $scope.copay = [];
        $scope.eligibility = [];
        $scope.copayAmountShow = false;
        $scope.paymentMethod = 'stripe';

        var currentYear = moment().format('YYYY');
        var pastYear = moment("1960", "YYYY").year();
        // var month_year = moment().set({'year':1960}).format('YYYY');
        $scope.yearOptions = [];
        for (currentYear; currentYear >= pastYear; currentYear--) {
            $scope.yearOptions.push(currentYear);
        }


        $scope.patientGroupDetail = function () {
            var patient_id = '';
            if ($rootScope.user.user_role === 'patient') {
                patient_id = $rootScope.user.patients[0].id;
            } else if ($rootScope.user.user_role === 'nurse') {
                patient_id = $stateParams.patient;
            }
            Service.httpGet('/group/patient-group-detail', { 'patient_id': patient_id }, function (response) {
                if (response.success) {
                    $scope.groupInfo = response.data;
                }
            }, function (error) {

            });
        };

        $scope.nextStep = function (step) {
            switch (step) {
                case 'stepOne':
                    if ($scope.form['cartStepOne'].$valid) {
                        $scope.cartStepOne = false;
                        if ($scope.cartInfo.questionnaire === 0) {
                            $scope.cartStepTwo = false;
                            $scope.cartStepThree = true;
                            $scope['activeStepTree'] = "active";
                        } else {
                            $scope.getClinicQestionnaire();
                            $scope.cartStepTwo = true;
                            $scope['activeStepTwo'] = "active";
                        }
                        if ($scope.appointmentForm.reason == 'Other') {
                            $scope.appointmentForm.reason = ($scope.otherReasonOfVisit) ? $scope.otherReasonOfVisit : 'other';
                        }
                    }
                    break;
                case 'stepTwo':
                    $scope.cartStepTwo = false;
                    $scope.cartStepThree = true;
                    //                    $scope.getPatientInsurenceDetail();
                    $scope['activeStepThree'] = "active";
                    break;
                case 'stepThree':
                    if ($scope.form['cartStepThree'].$valid) {
                        $scope.updateQuestionnairDate();

                        /**
                         * Book an Appointment
                         */
                        if (!$scope.insurenceVerifyStatus) {
                            if ($scope.cartInfo.payment_at_booking) {
                                if ($scope.groupInfo.copay != undefined && $scope.groupInfo.copay > 0) {
                                    $scope.appointmentAmount = $scope.groupInfo.copay;
                                } else {
                                    $scope.appointmentAmount = $scope.clinicInfo.user.fees;
                                }
                            } else {
                                $scope.appointmentAmount = 0;
                            }

                        }
                        if (!$scope.cartInfo.payment_at_booking) {
                            if (!$scope.term.accept_terms_condition) {
                                Service.bootboxAlert('accept_terms_condition');
                                return false;
                            }

                            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
                            $scope.submitAppointment();
                        } else {
                            if ($scope.currentPaymentTab === 'insurence' && $scope.insurenceDetail) {
                                $scope.paymentTab = true;
                                $scope.card = true;
                                $scope.currentPaymentTab = 'card';
                                $scope.publicKey = '';
                                UtilityService.angularElementByID('insurenceDiv').removeClass('active');
                                UtilityService.angularElementByID('cardDiv').addClass('active');
                                $timeout(function () {
                                    $scope.form['cartStepThree'].$setPristine();
                                    $scope.form['cartStepThree'].$setUntouched();
                                }, 200);

                                return false;
                            }
                            if ($scope.currentPaymentTab === 'insurence' && !$scope.insurenceDetail) {

                                UtilityService.showToast('error', Message.getErrorMessage('complete_insurence_detail'));
                                return false;
                            }
                            /**
                             * Stripe Response Handler
                             */
                            //                            if($scope.paymentMethod == 'goldenpay'){
                            //                              $scope.term.accept_terms_condition = true;
                            //                            }

                            if (!$scope.term.accept_terms_condition) {

                                Service.bootboxAlert('accept_terms_condition');
                            } else {

                                /*
                                 * check payment method that which payment method will use strip or authorize
                                 */
                                console.log("$scope.paymentMethod", $scope.paymentMethod);
                                if ($scope.paymentMethod == 'goldenpay') {
                                    $scope.goldenPayRedirect();
                                } else if ($scope.paymentMethod == 'authorize') {
                                    $scope.doAuthorizedPayment();
                                } else if ($scope.paymentMethod == 'singular_payment') {
                                    $scope.doSingularPayment();
                                } else if ($scope.paymentMethod == 'flutterwave') {
                                    $scope.doFlutterwavePayment();
                                } else {
                                    /**
                                     * Check condition for public and private key exist
                                     */
                                    if ($scope.clinicInfo.payment_settings.length) {
                                        $scope.paymentKey = $scope.clinicInfo.payment_settings[0];
                                        $scope.publicKey = $scope.paymentKey.setting['stripe_public_key'];
                                        if (!$scope.paymentKey.setting['stripe_public_key'] || !$scope.paymentKey.setting['stripe_private_key']) {
                                            UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                            return false;
                                        }
                                    } else {
                                        UtilityService.showToast('error', Message.getErrorMessage('payment_detail_not_found'));
                                        return false;
                                    }
                                    $scope.paymentBtn = true;
                                    try {

                                        Service.stripeCallback($scope.cardForm, $scope.publicKey,
                                            function (err, data) {

                                                $scope.paymentBtn = false;
                                                if (err) {
                                                    UtilityService.showToast('error', err.message);
                                                    return false;
                                                } else {
                                                    $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
                                                    $scope.appointmentForm.payment.token = data.id;
                                                    $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
                                                    $scope.submitAppointment();
                                                }
                                                $timeout(function () {
                                                    $scope.$apply();
                                                }, 200);
                                            });
                                    }
                                    catch (err) {
                                        $scope.paymentBtn = false;
                                        UtilityService.showToast('error', Message.getErrorMessage('invalid_stripe_detail'));
                                        return false;
                                    }
                                }

                            }
                        }
                    }
                    break;
                default:
                    //                    $scope.cartStepFour = true;
                    //                    $scope.cartStepThree = false;
                    //                    $scope['activeStepTwo'] = "active";
                    break;
            }
        };

        /*
         * Submit Appointment
         */
        $scope.submitAppointment = function () {
            $scope.paymentBtn = true;
            var request = '/cart/request-cart-apointment';
            Service.httpPost(request, $scope.appointmentForm, function (response) {
                if (response.success) {
                    if ($scope.paymentMethod == 'goldenpay' && $scope.appointmentAmount > 0) {
                        console.log("response", response.data.url);
                        if (response.data.url != undefined) {
                            $window.location.href = response.data.url;
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        }
                    } else if ($scope.paymentMethod == 'flutterwave' && $scope.appointmentAmount > 0) {

                        if (response.data != undefined) {

                            $window.location.href = response.data;
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
                        }
                    } else {
                        $scope.instantBookingStatus = false;
                        $scope.cartStepThree = false;
                        $scope.cartStepFour = true;
                        $scope['activeStepFour'] = "active";

                        //                        $scope.broadcastAppRequest($scope.appointmentForm.cart_id);
                        UtilityService.showToast('success', Message.getSuccessMessage('appointment_booked'));

                        var tmpParams = response.data;
                        if ($rootScope.userRole === 'patient') {
                            tmpParams['clinic_id'] = $scope.userDetail['patients'][0]['clinic_id']['id'];
                            $scope.clinic_id = parseInt($scope.userDetail['patients'][0]['clinic_id']['id']);
                        } else if ($rootScope.userRole === 'nurse') {
                            tmpParams['clinic_id'] = $rootScope.user.nurse.clinic_id;
                            $scope.clinic_id = parseInt($rootScope.user.nurse.clinic_id);
                        }

                        $scope.prortc.sendNotification($rootScope.user.id, '', tmpParams, 'cart_book_appointment');
                    }
                    $scope.appointment_code = response.data.id;

                } else {
                    if (response.errors.length) {
                        if (response.errors[0]['message']['name'] === 'Exception') {
                            UtilityService.showToast('error', ((response.errors.length) ? Message.getErrorMessage('invalid_stripe_detail') : Message.getErrorMessage('api_error')));
                        } else {
                            UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                        }
                    } else {
                        if (response.errors.message != '') {
                            UtilityService.showToast('error', response.errors.message);
                        } else {
                            UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                        }
                    }
                    //UtilityService.showToast('error', ((response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error')));
                }
                $scope.paymentBtn = false;

            }, function (error) {
                $scope.paymentBtn = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @descH get Cart deatil
         * @params $stateParam.id (cart id)
         * @returns detail
         */
        $scope.cartDetail = function (cartId) {
            Service.httpGet('/cart/detail', { id: cartId }, function (response) {
                if (response.success) {
                    if (response.data) {
                        $scope.cartInfo = response.data;
                        if ($scope.cartInfo.reason_of_visit === 0 && $scope.cartInfo.add_note === 0 && $scope.cartInfo.questionnaire === 0 && $scope.cartInfo.payment_at_booking === 0) {
                            $scope.cartStepOne = false;
                            //                            $scope.cartStepFour = true;
                            $scope.cartStepThree = true;
                        }
                        if ($scope.cartInfo.reason_of_visit === 0 && $scope.cartInfo.add_note === 0) {
                            $scope.cartStepOne = false;
                            if ($scope.cartInfo.questionnaire === 1) {
                                $scope.getClinicQestionnaire();
                                $scope.cartStepTwo = true;
                            } else if ($scope.cartInfo.questionnaire === 0 && $scope.cartInfo.payment_at_booking === 1) {
                                $scope.cartStepThree = true;
                            }
                        }
                        if ($scope.cartInfo.reason_of_visit === 1) {
                            $scope.getReasonForVisit();
                        }
                        //                        $scope.getPatientInsurenceDetail();
                        $scope.checkClinicPaymentMethod();
                        $scope.checkClinicInfo();
                        $scope.patientGroupDetail();

                    }
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }

            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /*
         * Store Questionare 
         */
        //        $scope.getPatientInsurenceDetail = function () {
        //            $scope.insurenceDetail = [];
        //            Service.httpGet('/patient/' + $scope.userDetail.patients[0]['id'] + '/insurence-detail', {}, function (response) {
        //                if (response.success) {
        //                    $scope.insurenceDetail = response.data;
        //                } else {
        //                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        //                }
        //            }, function (error) {
        //                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        //            });
        //        };

        /**
         * show insurance stripe
         */
        $scope.showInsuranceStripe = function (status) {
            $('.bothdetial').hide();
            $scope.appointmentForm.is_insurance = false;
            if (status == 'yes') {
                $('.verifyInsurancebtn').show();
                $('#insureanceDiv').show();
                if ($scope.insurenceDetail) {
                    $('.cardDiv').hide();
                }
            } else {
                $scope.copayAmountShow = false;
                $('.cardDiv').show();
            }
        };

        $scope.verifyInsuranceDetail = function () {
            $scope.verifyBtn = true;
            Service.httpPost('/appointment/verify-insurance', { patient_id: $scope.appointmentForm.appointment.patient_id }, function (response) {
                if (response.success) {
                    $scope.insurenceVerifyStatus = true;
                    $scope.appointmentAmount = response.data.amount.amount;
                    $scope.appointmentForm.is_insurance = true;
                    console.log($scope.appointmentAmount);
                    $scope.assignInsuranceDetail(response.data);
                } else {
                    $('#confirmModal').modal("show");
                }
                $scope.verifyBtn = false;

            }, function (error) {
                $scope.verifyBtn = false;
                $('#confirmModal').modal("show");
            })

        };

        $scope.assignInsuranceDetail = function (data) {

            $scope.copay.patient_name = $rootScope.user.first_name;
            $scope.copay.amount = (data.amount.amount) ? data.amount.amount : '';
            $scope.copay.coverage_level = (data.coverage_level) ? data.coverage_level : '';

            //eligibility data
            $scope.eligibility.name = data.data.subscriber.first_name + " " + data.data.subscriber.last_name;
            $scope.eligibility.dob = (data.data.subscriber.birth_date) ? data.data.subscriber.birth_date : '';
            $scope.eligibility.gender = (data.data.subscriber.gender) ? data.data.subscriber.gender : '';
            $scope.eligibility.subscriber_id = (data.data.subscriber.id) ? data.data.subscriber.id : '';
            $scope.eligibility.payer = (data.data.payer.name) ? data.data.payer.name : '';

            $scope.eligibility.plan = (data.data.coverage.group_description) ? data.data.coverage.group_description : '';
            $scope.eligibility.number = (data.data.subscriber.group_number) ? data.data.subscriber.group_number : '';
            $scope.eligibility.coverage_level = (data.data.coverage.level) ? data.data.coverage.level : '';
            $scope.eligibility.eligibility_date = (data.data.coverage.deductibles[0].eligibility_date) ? data.data.coverage.deductibles[0].eligibility_date : '';
            if (data.data.coverage.active) {
                $scope.eligibility.coverage_active = 'Active';
            } else {
                $scope.eligibility.coverage_active = 'Inactive';
            }
            $timeout(function () {
                $('#pokitModal').modal("show");
                $scope.copayAmountShow = true;
            }, 2000);
        }

        $scope.doAuthorizedPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.submitAppointment();
        }

        $scope.goldenPayRedirect = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            $scope.appointmentForm.payment.locale = $scope.goldenpayObj.locale;
            $scope.appointmentForm.payment.cardtype = $scope.goldenpayObj.cardType;
            $scope.submitAppointment();
        }

        $scope.doSingularPayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            // $scope.appointmentForm.payment.locale = $scope.goldenpayObj.locale;
            // $scope.appointmentForm.payment.cardtype = $scope.goldenpayObj.cardType;
            $scope.submitAppointment();
        }

        $scope.doFlutterwavePayment = function () {
            $scope.appointmentForm.questionnaire = $scope.qestionnaireForm;
            $scope.appointmentForm.payment.token = '';
            $scope.appointmentForm.payment.amount = $scope.appointmentAmount;
            $scope.appointmentForm.payment.card = $scope.cardForm;
            // $scope.appointmentForm.payment.locale = $scope.goldenpayObj.locale;
            // $scope.appointmentForm.payment.cardtype = $scope.goldenpayObj.cardType;
            console.log("Flutterwave");
            $scope.submitAppointment();
        }


        $scope.checkClinicPaymentMethod = function () {
            var clinicId;
            if ($rootScope.user.user_role === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id
            } else {
                clinicId = $scope.userDetail['patients'][0]['clinic_id']['id'];
            }
            Service.httpGet('/clinic/clinic-payment-method', clinicId, function (response) {
                if (response.success) {
                    $scope.paymentMethod = response.data.payment_gateway;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };
        /**
         * @descH check clinic fees
         * @returns {undefined}
         */
        $scope.checkClinicInfo = function () {
            var clinicId;
            if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id
            } else {
                clinicId = $scope.userDetail['patients'][0]['clinic_id']['id'];
            }
            Service.httpGet('/clinic/clinic-info-for-cart', { 'expand': 'payment_settings,user', clinic_id: clinicId }, function (response) {
                if (response.success) {
                    $scope.clinicInfo = response.data;
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * @descH get clinic reason for visit 
         * @returns reson list
         */
        $scope.getReasonForVisit = function () {
            $scope.reasonListLoader = true;
            Service.httpGet('/cart/clinic-reason-list', {}, function (response) {
                if (response.success) {
                    $scope.reasonOfVisitList = response.data;
                    $timeout(function () {
                        UtilityService.angularElementByClass('select-picker').selectpicker('refresh');
                    }, 200);
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.reasonListLoader = false;
            }, function (error) {
                $scope.reasonListLoader = false;
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        }

        /**
         * @descH if the reason other is select by patient than open text field
         */
        $scope.checkothervlaue = function () {
            if ($scope.appointmentForm.reason == 'Other') {
                $('.otherReason').show();
            } else {
                $scope.otherReasonOfVisit = '';
                $('.otherReason').hide();
            }
        }

        /*
         * Store Questionare 
         */
        $scope.qestionnaireForm = [{
            clinic_questionnaire_id: '',
            answer: {
                status: ''
            }
        },
        {
            clinic_questionnaire_id: '',
            answer: {
                referring: ''
            }
        },
        {
            clinic_questionnaire_id: '',
            answer: {
                date_of_physical_exam: ''
            }
        },
        {
            clinic_questionnaire_id: '',
            answer: {
                measles: false,
                mumps: false,
                rubella: false,
                chickenpox: false,
                rheumatic_fever: false,
                polio: false
            }
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                tetanus: false,
                date: ''
            }, {
                pneumonia: false,
                date: ''
            }, {
                hepatitis: false,
                date: ''
            }, {
                influenza: false,
                date: ''
            }, {
                chickenpox: false,
                date: ''
            }, {
                mmr: false,
                date: ''
            }]
        },
        {
            clinic_questionnaire_id: '',
            answer: ''
        },
        // {clinic_questionnaire_id: '', answer: {other_problem_diagnose: ''}},
        //{clinic_questionnaire_id: '', answer: [{year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}]},
        {
            clinic_questionnaire_id: '',
            answer: [{
                year: '',
                reason: '',
                hospital: ''
            }, {
                year: '',
                reason: '',
                hospital: ''
            }, {
                year: '',
                reason: '',
                hospital: ''
            }]
        },
        //{clinic_questionnaire_id: '', transfusion: 'no', answer: [{year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}, {year: '2016', reason: '', hospital: ''}]},
        //{clinic_questionnaire_id: '', transfusion: 'no', answer: [{year: '', reason: '', hospital: ''}, {year: '', reason: '', hospital: ''}, {year: '', reason: '', hospital: ''}]},
        {
            clinic_questionnaire_id: '',
            answer: [{
                year: '',
                reason: '',
                hospital: ''
            }, {
                year: '',
                reason: '',
                hospital: ''
            }, {
                year: '',
                reason: '',
                hospital: ''
            }, {
                transfusion: 'no'
            }]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                drug: '',
                strength: '',
                frequency: ''
            }, {
                drug: '',
                strength: '',
                frequency: ''
            }, {
                drug: '',
                strength: '',
                frequency: ''
            }]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                drug: '',
                reaction: ''
            }, {
                drug: '',
                reaction: ''
            }]
        },
        {
            clinic_questionnaire_id: '',
            answer: {
                exercise: 'no',
                none: 'none',
                coffee: 'coffee',
                tea: 'tea',
                cola: 'cola',
                alcohol: 'no',
                no_of_years: '',
                year_quit: '',
                drugs: 'no',
                father_age: '',
                father_health_problems: '',
                mother_age: '',
                mother_health_problems: '',
                father_gender: 'male',
                father_gender_text: '',
                mother_gender: 'female',
                mother_gender_text: ''
            }
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                skin: false,
                skin_text: ''
            }, {
                chest_heart: false,
                chest_heart_text: ''
            }, {
                recent_changes_in: false,
                recent_changes_in_text: ''
            }, {
                head_neck: false,
                head_neck_text: ''
            }, {
                back: false,
                back_text: ''
            }, {
                weight: false,
                weight_text: ''
            }, {
                ears: false,
                ears_text: ''
            }, {
                intestinal: false,
                intestinal_text: ''
            }, {
                energy_level: false,
                energy_level_text: ''
            }, {
                nose: false,
                nose_text: ''
            }, {
                bladder: false,
                bladder_text: ''
            }, {
                ability_to_sleep: false,
                ability_to_sleep_text: ''
            }, {
                throat: false,
                throat_text: ''
            }, {
                bowel: false,
                bowel_text: ''
            }, {
                other_pain_discomfort: false,
                other_pain_discomfort_text: ''
            }, {
                lungs: false,
                lungs_text: ''
            }, {
                circulation: false,
                circulation_text: ''
            }]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                label: 'Do you have in decrease in libido(sex drive)?',
                index: 0,
                option: 'no'
            }, {
                label: 'Do you have a lack of anergy?(All you want to do is sit on the sofa,watch TV)',
                index: 1,
                option: 'no'
            }, {
                label: 'Do you have lost muscle mass: lost strength and endurance?',
                index: 2,
                option: 'no'
            }, {
                label: 'Have you lost hight?',
                index: 3,
                option: 'no'
            }, {
                label: 'Have you noticed a decrease in enjoyment of life?',
                index: 4,
                option: 'no'
            }, {
                label: 'Have you sad and grumpy?',
                index: 5,
                option: 'no'
            }, {
                label: 'Are your erections less strong?',
                index: 6,
                option: 'no'
            }, {
                label: 'Have you noticed a recent deterioration in your ability to play sports?',
                index: 7,
                option: 'no'
            }, {
                label: 'Do you always feel like you need to take a nap?',
                index: 8,
                option: 'no'
            }, {
                label: 'It is hard to concentrate at work? Do think your thinking is "cloudy"',
                index: 9,
                option: 'no'
            }
            ]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                label: 'Aching/pain',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Heaviness',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Tiredness/fatigue',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Itching/Burning',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Swollen Ankles',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Leg Cramps',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Restless legs',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Throbbing',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Others',
                option: 'no',
                left: '',
                right: '',
                comment: ''
            },
            ]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                label: 'Vein Stripping',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Vein Injections',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Leg Ulcerations',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Blood clots',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }, {
                label: 'Phlebitis',
                option: 'no',
                left: '',
                right: '',
                date: '',
                comment: ''
            }
            ]
        },
        {
            clinic_questionnaire_id: '',
            answer: [{
                label: 'Do you have a family history of varicose vein?',
                index: 0,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Have your symtoms worsened in recent months?',
                index: 1,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you take any medication for pain in your legs?',
                index: 2,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you elevate your legs for discomfort?',
                index: 3,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you exercise?',
                index: 4,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you wear/have you worm compression stockings?',
                index: 5,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Do you have difficulty walking?',
                index: 6,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Does your occupation require prolonged standing?',
                index: 7,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }, {
                label: 'Does your occupation require prolonged sitting?',
                index: 8,
                option: 'no',
                left: '',
                right: '',
                comment: ''
            }

            ]
        },
        {
            clinic_questionnaire_id: '',
            answer: {
                pain_level: 0,
            },
        }
        ];

        /*
         * Get clinic Qesstionnaire
         */
        $scope.getClinicQestionnaire = function () {
            var clinicId;
            if ($rootScope.userRole === 'nurse') {
                clinicId = $rootScope.user.nurse.clinic_id
            } else {
                clinicId = $scope.userDetail['patients'][0]['clinic_id']['id'];
            }
            Service.httpGet('/clinic-questionnaire/questionnaire-list', { clinic_id: clinicId }, function (response) {
                if (response.success) {
                    $timeout(function () {
                        UtilityService.angularElementByClass('select-picker').selectpicker('refresh');
                    }, 200);
                    $scope.qestionnaire = {
                        questionRowOne: [],
                        questionRowTwo: [],
                        questionRowThree: [],
                        questionRowFour: [],
                        questionRowFive: [],
                        questionRowSix: [],
                        questionRowSeven: [],
                        questionRowEight: [],
                        questionRowNine: [],
                        questionRowTen: [],
                        questionRowEleven: [],
                        questionRowTwelve: [],
                        questionRowThirteen: [],
                        questionRowFourteen: []
                    };
                    response.data.forEach(function (data) {
                        if (data.questionnaire_id === 1 || data.questionnaire_id === 2 || data.questionnaire_id === 3) {
                            $scope.qestionnaire.questionRowOne.push(data);
                        }
                        if (data.questionnaire_id === 4 || data.questionnaire_id === 5) {
                            $scope.qestionnaire.questionRowTwo.push(data);
                        }
                        if (data.questionnaire_id === 6) {
                            $scope.qestionnaire.questionRowThree.push(data);
                        }
                        if (data.questionnaire_id === 7) {
                            $scope.qestionnaire.questionRowFour.push(data);
                        }
                        if (data.questionnaire_id === 8) {
                            $scope.qestionnaire.questionRowFive.push(data);
                        }
                        if (data.questionnaire_id === 9) {
                            $scope.qestionnaire.questionRowSix.push(data);
                        }
                        if (data.questionnaire_id === 10) {
                            $scope.qestionnaire.questionRowSeven.push(data);
                        }
                        if (data.questionnaire_id === 11) {
                            $scope.qestionnaire.questionRowEight.push(data);
                        }
                        if (data.questionnaire_id === 12) {
                            $scope.qestionnaire.questionRowNine.push(data);
                        }
                        if (data.questionnaire_id === 13) {
                            $scope.qestionnaire.questionRowTen.push(data);
                        }
                        if (data.questionnaire_id === 14) {
                            $scope.qestionnaire.questionRowEleven.push(data);
                        }
                        if (data.questionnaire_id === 15) {
                            $scope.qestionnaire.questionRowTwelve.push(data);
                        }
                        if (data.questionnaire_id === 16) {
                            $scope.qestionnaire.questionRowThirteen.push(data);
                        }
                        if (data.questionnaire_id === 17) {
                            $scope.qestionnaire.questionRowFourteen.push(data);
                        }
                    });
                    $scope.noQuestionnaireFound = (response.data.length) ? false : true;
                    $scope.getQuestionnareAnswers();
                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * Get Questionnare Answers
         */
        $scope.getQuestionnareAnswers = function () {
            $scope.myQuestionnareAnswers = [];
            Service.httpGet('/clinic-questionnaire/questionnaire-answer', {}, function (response) {
                if (response.success) {
                    response.data.forEach(function (data) {
                        if (response.data.length) {
                            if (data.question.id == 1) {
                                $scope.qestionnaireForm[0]['answer']['status'] = data.answer.status;
                            }
                            if (data.question.id == 2) {
                                $scope.qestionnaireForm[1]['answer']['referring'] = data.answer.referring;
                            }
                            if (data.question.id == 3) {
                                $scope.qestionnaireForm[2]['answer']['date_of_physical_exam'] = ((data.answer.date_of_physical_exam) ? new Date(data.answer.date_of_physical_exam) : '');
                            }
                            if (data.question.id == 4) {
                                angular.forEach(Object.keys(data.answer), function (illness, key) {
                                    $scope.qestionnaireForm[3]['answer'][illness] = (data.answer[illness]) ? data.answer[illness] : false;
                                });
                            }
                            if (data.question.id == 5) {
                                angular.forEach(data.answer, function (ImmuniDates, key) {
                                    var immuniDatesObjArr = Object.keys(ImmuniDates);

                                    if (immuniDatesObjArr[0]) {
                                        $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[0]] = (data['answer'][key][immuniDatesObjArr[0]]) ? true : false;
                                    }
                                    if (immuniDatesObjArr[1]) {
                                        // $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[1]] = (data['answer'][key][immuniDatesObjArr[1]]) ? true : false;
                                        $scope.qestionnaireForm[4]['answer'][key][immuniDatesObjArr[1]] = (data['answer'][key][immuniDatesObjArr[1]]) ? new Date(data['answer'][key][immuniDatesObjArr[1]]) : '';
                                    }
                                });
                            }
                            if (data.question.id == 6) {
                                $scope.qestionnaireForm[5]['answer'] = (data.answer) ? data.answer : '';
                                //$scope.qestionnaireForm[5]['answer']['other_problem_diagnose'] = (data.answer) ? data.answer.other_problem_diagnose : '';
                            }
                            if (data.question.id == 7) {

                                angular.forEach(data.answer, function (surgeriesHads, key) {
                                    var surgeriesHadsArr = Object.keys(surgeriesHads);
                                    if (surgeriesHadsArr[0]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[0]] = (data['answer'][key][surgeriesHadsArr[0]]) ? data['answer'][key][surgeriesHadsArr[0]] : '';
                                    }
                                    if (surgeriesHadsArr[1]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[1]] = (data['answer'][key][surgeriesHadsArr[1]]) ? data['answer'][key][surgeriesHadsArr[1]] : '';
                                    }
                                    if (surgeriesHadsArr[2]) {
                                        $scope.qestionnaireForm[6]['answer'][key][surgeriesHadsArr[2]] = (data['answer'][key][surgeriesHadsArr[2]]) ? data['answer'][key][surgeriesHadsArr[2]] : '';
                                    }
                                });

                            }
                            if (data.question.id == 8) {

                                angular.forEach(data.answer, function (hospitalization, key) {

                                    var hospitalizationArr = Object.keys(hospitalization);

                                    if (hospitalizationArr[0]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[0]] = (data['answer'][key][hospitalizationArr[0]]) ? data['answer'][key][hospitalizationArr[0]] : '';
                                    }
                                    if (hospitalizationArr[1]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[1]] = (data['answer'][key][hospitalizationArr[1]]) ? data['answer'][key][hospitalizationArr[1]] : '';
                                    }
                                    if (hospitalizationArr[2]) {
                                        $scope.qestionnaireForm[7]['answer'][key][hospitalizationArr[2]] = (data['answer'][key][hospitalizationArr[2]]) ? data['answer'][key][hospitalizationArr[2]] : '';
                                    }
                                    // added
                                    if (hospitalization.transfusion) {
                                        $scope.qestionnaireForm[7]['answer'][3]['transfusion'] = (hospitalization.transfusion == 'yes') ? 'yes' : 'no';
                                    }
                                });

                                //  $scope.qestionnaireForm[7]['transfusion'] = (data['transfusion']) ? 'yes' : 'no';
                            }
                            if (data.question.id == 9) {
                                angular.forEach(data.answer, function (prescribedDrugs, key) {
                                    var prescribedDrugsArr = Object.keys(prescribedDrugs);
                                    if (prescribedDrugsArr[0]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[0]] = (data['answer'][key][prescribedDrugsArr[0]]) ? data['answer'][key][prescribedDrugsArr[0]] : '';
                                    }
                                    if (prescribedDrugsArr[1]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[1]] = (data['answer'][key][prescribedDrugsArr[1]]) ? data['answer'][key][prescribedDrugsArr[1]] : '';
                                    }
                                    if (prescribedDrugsArr[2]) {
                                        $scope.qestionnaireForm[8]['answer'][key][prescribedDrugsArr[2]] = (data['answer'][key][prescribedDrugsArr[2]]) ? data['answer'][key][prescribedDrugsArr[2]] : '';
                                    }
                                });
                            }
                            if (data.question.id == 10) {
                                angular.forEach(data.answer, function (allergicMedication, key) {
                                    var allergicMedicationArr = Object.keys(allergicMedication);
                                    if (allergicMedicationArr[0]) {
                                        $scope.qestionnaireForm[9]['answer'][key][allergicMedicationArr[0]] = (data['answer'][key][allergicMedicationArr[0]]) ? data['answer'][key][allergicMedicationArr[0]] : '';
                                    }
                                    if (allergicMedicationArr[1]) {
                                        $scope.qestionnaireForm[9]['answer'][key][allergicMedicationArr[1]] = (data['answer'][key][allergicMedicationArr[1]]) ? data['answer'][key][allergicMedicationArr[1]] : '';
                                    }
                                });
                            }
                            if (data.question.id == 11) {
                                var healthHabitsArr = Object.keys(data.answer);
                                angular.forEach(Object.keys(data.answer), function (healthHabits, key) {
                                    $scope.qestionnaireForm[10]['answer'][healthHabitsArr[key]] = (data.answer[healthHabitsArr[key]]) ? data['answer'][healthHabitsArr[key]] : ((key === 0) ? 'no' : '');
                                });
                            }

                            if (data.question.id == 12) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    var arr = Object.keys(otherData);
                                    if (arr[0]) {
                                        $scope.qestionnaireForm[11]['answer'][key][arr[0]] = (data.answer[key][arr[0]]) ? data.answer[key][arr[0]] : false;
                                    }
                                    if (arr[1]) {
                                        $scope.qestionnaireForm[11]['answer'][key][arr[1]] = (data.answer[key][arr[1]]) ? data.answer[key][arr[1]] : '';
                                    }
                                });

                            }
                            if (data.question.id == 13) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[12]['answer'][key] = otherData;
                                });
                            }
                            if (data.question.id == 14) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[13]['answer'][key] = otherData;
                                });
                            }
                            if (data.question.id == 15) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[14]['answer'][key] = otherData;
                                    if ($scope.qestionnaireForm[14]['answer'][key].date) {
                                        $scope.qestionnaireForm[14]['answer'][key].date = ($scope.qestionnaireForm[14]['answer'][key].date) ? new Date($scope.qestionnaireForm[14]['answer'][key].date) : '';
                                    }
                                });
                            }
                            if (data.question.id == 16) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[15]['answer'][key] = otherData;
                                });
                            }
                            if (data.question.id == 17) {
                                angular.forEach(data.answer, function (otherData, key) {
                                    $scope.qestionnaireForm[16]['answer'][key] = otherData;
                                });
                            }
                        }
                    });

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
            }, function (error) {
                UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
            });
        };

        /**
         * 
         */
        $scope.openCalendar = function (index) {
            $scope.opend[index] = true;
        };

        $scope.goHome = function () {
            if ($scope.userRole === 'patient') {
                $state.go('patient.home');
            } else if ($scope.userRole === 'nurse') {
                $state.go('nurse.appointment');
            }
        }

        if ($state.current.name === 'patient.bookCartAppointment' || $state.current.name === 'nurse.bookCartAppointment') {
            $scope.cartDetail($stateParams.id);
        }

        $scope.updateQuestionnairDate = function () {
            angular.forEach($scope.qestionnaireForm, function (value, key) {
                if (key == 2) {
                    value.answer.date_of_physical_exam = UtilityService.dbDateFormate(value.answer.date_of_physical_exam);
                }
                if (key == 4) {
                    angular.forEach(value.answer, function (data, keys) {
                        data.date = UtilityService.dbDateFormate(data.date);
                    });
                }
                if (key == 14) {
                    angular.forEach(value.answer, function (data, keys) {
                        data.date = UtilityService.dbDateFormate(data.date);
                    });
                }
            });
        }

        $scope.changeAlcohalValue = function (value) {
            if (value === 'no') {
                $scope.qestionnaireForm[10]['answer']['no_of_years'] = '';
                $scope.qestionnaireForm[10]['answer']['year_quit'] = '';
            }
        }
        $scope.changeQuestionnaireChkValue = function (qNo, index) {
            $scope.qestionnaireForm[qNo]['answer'][index]['left'] = '';
            $scope.qestionnaireForm[qNo]['answer'][index]['right'] = '';
            $scope.qestionnaireForm[qNo]['answer'][index]['comment'] = '';
            if ($scope.qestionnaireForm[qNo]['answer'][index]['date']) {
                $scope.qestionnaireForm[qNo]['answer'][index]['date'] = '';
            }
        }

        $scope.doQuestionnaireDateBlank = function (qNo, index, field) {
            if ($scope.qestionnaireForm[qNo]['answer'][index][field]) {
                $scope.qestionnaireForm[qNo]['answer'][index]['date'] = '';
            }
        }


    }

    angular.module('careclixApp.Cart').controller('CartBookAppointmentController', ['$scope', '$rootScope', '$state', '$stateParams', '$timeout', '$filter', '$window', 'AdminService', 'Service', 'UtilityService', 'UtilityFactory', '$translatePartialLoader', CartBookAppointmentController])

}());